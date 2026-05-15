@extends('layouts.app')

@section('contenido')

<!-- CDN: DataTables, Axios -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<style>
    #modal-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        justify-content: center;
        align-items: center;
    }
    #modal-overlay.active { display: flex; }
    #modal-box {
        background: white;
        padding: 30px;
        border-radius: 8px;
        width: 500px;
        max-width: 95%;
        max-height: 90vh;
        overflow-y: auto;
    }
    #modal-box h3 { margin-top: 0; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; font-weight: bold; margin-bottom: 4px; }
    .form-group input { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
    .form-group input.error { border-color: red; }
    .form-group .error-msg { color: red; font-size: 12px; margin-top: 3px; display: none; }
    .form-group .error-msg.visible { display: block; }
    .btn-group { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
    #msg-ok { display: none; background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    #msg-ok.visible { display: block; }
</style>

<h2>Gestión de Clientes (JS)</h2>

<div id="msg-ok"></div>

<button onclick="abrirModalCrear()" style="margin-bottom:15px">+ Nuevo cliente</button>

<table id="tabla-clientes" class="display" style="width:100%">
    <thead>
        <tr>
            <th>CIF</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>País</th>
            <th>Moneda</th>
            <th>Cuota</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

<!-- MODAL -->
<div id="modal-overlay">
    <div id="modal-box">
        <h3 id="modal-titulo">Nuevo cliente</h3>

        <div class="form-group">
            <label>CIF *</label>
            <input type="text" id="f-cif" placeholder="B12345678">
            <div class="error-msg" id="err-cif"></div>
        </div>
        <div class="form-group">
            <label>Nombre *</label>
            <input type="text" id="f-nombre">
            <div class="error-msg" id="err-nombre"></div>
        </div>
        <div class="form-group">
            <label>Teléfono</label>
            <input type="text" id="f-telefono">
            <div class="error-msg" id="err-telefono"></div>
        </div>
        <div class="form-group">
            <label>Correo</label>
            <input type="email" id="f-correo">
            <div class="error-msg" id="err-correo"></div>
        </div>
        <div class="form-group">
            <label>Cuenta corriente (IBAN)</label>
            <input type="text" id="f-cuenta">
        </div>
        <div class="form-group">
            <label>País</label>
            <input type="text" id="f-pais" value="España">
        </div>
        <div class="form-group">
            <label>Moneda</label>
            <input type="text" id="f-moneda" value="EUR" maxlength="5">
        </div>
        <div class="form-group">
            <label>Importe cuota mensual (€)</label>
            <input type="number" step="0.01" id="f-importe" value="0">
            <div class="error-msg" id="err-importe"></div>
        </div>

        <div class="btn-group">
            <button onclick="cerrarModal()">Cancelar</button>
            <button onclick="guardarCliente()" id="btn-guardar">Guardar</button>
        </div>
    </div>
</div>

<script>
    // Token CSRF para las peticiones POST
    const CSRF = '<?= csrf_token() ?>';
    const BASE = '<?= miurl('') ?>';

    let tabla;
    let modoEdicion = false;
    let idEditando  = null;

    // -------------------------------------------------------
    // INICIALIZAR DATATABLE
    // -------------------------------------------------------
    $(document).ready(function () {
        tabla = $('#tabla-clientes').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            },
            columns: [
                { data: 'cif' },
                { data: 'nombre' },
                { data: 'telefono', defaultContent: '-' },
                { data: 'correo',   defaultContent: '-' },
                { data: 'pais',     defaultContent: '-' },
                { data: 'moneda',   defaultContent: 'EUR' },
                {
                    data: 'importe_cuota',
                    render: (d) => parseFloat(d).toFixed(2) + ' €'
                },
                {
                    data: null,
                    orderable: false,
                    render: (d, t, row) =>
                        `<button onclick="abrirModalEditar(${row.id})">Editar</button>
                         <button onclick="darDeBaja(${row.id}, '${row.nombre}')" style="color:red">Baja</button>`
                }
            ]
        });

        cargarClientes();
    });

    // -------------------------------------------------------
    // CARGAR CLIENTES
    // -------------------------------------------------------
    function cargarClientes() {
        axios.get(BASE + 'api/clientes')
            .then(res => {
                tabla.clear();
                tabla.rows.add(res.data);
                tabla.draw();
            })
            .catch(err => console.error('Error cargando clientes', err));
    }

    // -------------------------------------------------------
    // ABRIR MODAL CREAR
    // -------------------------------------------------------
    function abrirModalCrear() {
        modoEdicion = false;
        idEditando  = null;
        document.getElementById('modal-titulo').textContent = 'Nuevo cliente';
        document.getElementById('btn-guardar').textContent  = 'Guardar';
        limpiarFormulario();
        document.getElementById('modal-overlay').classList.add('active');
    }

    // -------------------------------------------------------
    // ABRIR MODAL EDITAR
    // -------------------------------------------------------
    function abrirModalEditar(id) {
        modoEdicion = true;
        idEditando  = id;
        document.getElementById('modal-titulo').textContent = 'Editar cliente';
        document.getElementById('btn-guardar').textContent  = 'Actualizar';
        limpiarFormulario();

        axios.get(BASE + 'api/clientes/' + id)
            .then(res => {
                const c = res.data;
                document.getElementById('f-cif').value      = c.cif      || '';
                document.getElementById('f-nombre').value   = c.nombre   || '';
                document.getElementById('f-telefono').value = c.telefono || '';
                document.getElementById('f-correo').value   = c.correo   || '';
                document.getElementById('f-cuenta').value   = c.cuenta_corriente || '';
                document.getElementById('f-pais').value     = c.pais     || 'España';
                document.getElementById('f-moneda').value   = c.moneda   || 'EUR';
                document.getElementById('f-importe').value  = c.importe_cuota || 0;
                document.getElementById('modal-overlay').classList.add('active');
            })
            .catch(() => mostrarError('No se pudo cargar el cliente'));
    }

    // -------------------------------------------------------
    // CERRAR MODAL
    // -------------------------------------------------------
    function cerrarModal() {
        document.getElementById('modal-overlay').classList.remove('active');
        limpiarFormulario();
    }

    // -------------------------------------------------------
    // VALIDACIÓN JS (antes de enviar)
    // -------------------------------------------------------
    function validarFormulario() {
        let valido = true;

        const cif    = document.getElementById('f-cif').value.trim();
        const nombre = document.getElementById('f-nombre').value.trim();
        const correo = document.getElementById('f-correo').value.trim();
        const importe = document.getElementById('f-importe').value;

        // CIF
        if (!cif) {
            mostrarErrorCampo('cif', 'El CIF es obligatorio');
            valido = false;
        } else {
            ocultarErrorCampo('cif');
        }

        // Nombre
        if (!nombre) {
            mostrarErrorCampo('nombre', 'El nombre es obligatorio');
            valido = false;
        } else {
            ocultarErrorCampo('nombre');
        }

        // Correo (opcional pero si existe debe ser válido)
        if (correo && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo)) {
            mostrarErrorCampo('correo', 'El correo no tiene formato válido');
            valido = false;
        } else {
            ocultarErrorCampo('correo');
        }

        // Importe
        if (importe && isNaN(parseFloat(importe))) {
            mostrarErrorCampo('importe', 'El importe debe ser un número');
            valido = false;
        } else {
            ocultarErrorCampo('importe');
        }

        return valido;
    }

    // -------------------------------------------------------
    // GUARDAR (crear o editar)
    // -------------------------------------------------------
    function guardarCliente() {
        if (!validarFormulario()) return;

        const datos = {
            _token:           CSRF,
            cif:              document.getElementById('f-cif').value.trim(),
            nombre:           document.getElementById('f-nombre').value.trim(),
            telefono:         document.getElementById('f-telefono').value.trim(),
            correo:           document.getElementById('f-correo').value.trim(),
            cuenta_corriente: document.getElementById('f-cuenta').value.trim(),
            pais:             document.getElementById('f-pais').value.trim(),
            moneda:           document.getElementById('f-moneda').value.trim(),
            importe_cuota:    document.getElementById('f-importe').value,
        };

        const url = modoEdicion
            ? BASE + 'api/clientes/' + idEditando
            : BASE + 'api/clientes';

        axios.post(url, datos)
            .then(res => {
                cerrarModal();
                cargarClientes();
                mostrarOk(res.data.mensaje);
            })
            .catch(err => {
                if (err.response && err.response.status === 422) {
                    // Errores de validación del servidor
                    const errores = err.response.data.errores;
                    for (const campo in errores) {
                        mostrarErrorCampo(campo, errores[campo]);
                    }
                } else {
                    mostrarError('Error al guardar el cliente');
                }
            });
    }

    // -------------------------------------------------------
    // DAR DE BAJA
    // -------------------------------------------------------
    function darDeBaja(id, nombre) {
        if (!confirm('¿Seguro que quieres dar de baja a "' + nombre + '"?')) return;

        axios.post(BASE + 'api/clientes/' + id + '/baja', { _token: CSRF })
            .then(res => {
                cargarClientes();
                mostrarOk(res.data.mensaje);
            })
            .catch(() => mostrarError('Error al dar de baja el cliente'));
    }

    // -------------------------------------------------------
    // HELPERS
    // -------------------------------------------------------
    function limpiarFormulario() {
        ['cif','nombre','telefono','correo','cuenta','pais','moneda','importe'].forEach(id => {
            const el = document.getElementById('f-' + id);
            if (el) el.value = id === 'pais' ? 'España' : id === 'moneda' ? 'EUR' : id === 'importe' ? '0' : '';
        });
        ['cif','nombre','correo','telefono','importe'].forEach(c => ocultarErrorCampo(c));
        ocultarOk();
    }

    function mostrarErrorCampo(campo, msg) {
        const input = document.getElementById('f-' + campo);
        const err   = document.getElementById('err-' + campo);
        if (input) input.classList.add('error');
        if (err)   { err.textContent = msg; err.classList.add('visible'); }
    }

    function ocultarErrorCampo(campo) {
        const input = document.getElementById('f-' + campo);
        const err   = document.getElementById('err-' + campo);
        if (input) input.classList.remove('error');
        if (err)   err.classList.remove('visible');
    }

    function mostrarOk(msg) {
        const el = document.getElementById('msg-ok');
        el.textContent = msg;
        el.classList.add('visible');
        setTimeout(() => el.classList.remove('visible'), 3000);
    }

    function ocultarOk() {
        document.getElementById('msg-ok').classList.remove('visible');
    }

    function mostrarError(msg) {
        alert(msg);
    }

    // Cerrar modal al hacer clic fuera
    document.getElementById('modal-overlay').addEventListener('click', function(e) {
        if (e.target === this) cerrarModal();
    });
</script>

@endsection
