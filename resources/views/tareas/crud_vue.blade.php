@extends('layouts.app')

@section('contenido')

<!-- CDN: Vue 3 + Axios -->
<script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<style>
    #app-tareas table { width: 100%; border-collapse: collapse; }
    #app-tareas th, #app-tareas td { padding: 8px 12px; border: 1px solid #ddd; text-align: left; }
    #app-tareas th { background: #0052cc; color: white; }
    #app-tareas tr:nth-child(even) { background: #f5f5f5; }

    .modal-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        justify-content: center;
        align-items: center;
    }
    .modal-overlay.active { display: flex; }
    .modal-box {
        background: white;
        padding: 30px;
        border-radius: 8px;
        width: 600px;
        max-width: 95%;
        max-height: 90vh;
        overflow-y: auto;
    }
    .modal-box h3 { margin-top: 0; }
    .form-group { margin-bottom: 12px; }
    .form-group label { display: block; font-weight: bold; margin-bottom: 4px; }
    .form-group input, .form-group select, .form-group textarea {
        width: 100%; padding: 8px; box-sizing: border-box;
        border: 1px solid #ccc; border-radius: 4px;
    }
    .form-group input.error, .form-group select.error, .form-group textarea.error {
        border-color: red;
    }
    .error-msg { color: red; font-size: 12px; margin-top: 3px; }
    .btn-group { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
    .msg-ok {
        background: #d4edda; color: #155724;
        padding: 10px; border-radius: 4px; margin-bottom: 15px;
    }
    .badge-P { background: #ffc107; padding: 2px 8px; border-radius: 4px; font-size: 12px; }
    .badge-R { background: #28a745; color:white; padding: 2px 8px; border-radius: 4px; font-size: 12px; }
    .badge-C { background: #dc3545; color:white; padding: 2px 8px; border-radius: 4px; font-size: 12px; }
    .badge-B { background: #6c757d; color:white; padding: 2px 8px; border-radius: 4px; font-size: 12px; }
</style>

<div id="app-tareas">

    <h2>Gestión de Tareas (Vue)</h2>

    <div v-if="msgOk" class="msg-ok">@{{ msgOk }}</div>

    <button @click="abrirModalCrear" style="margin-bottom:15px">+ Nueva tarea</button>

    <!-- BUSCADOR -->
    <input v-model="busqueda" placeholder="Buscar..." style="margin-bottom:10px; padding:8px; width:250px">

    <!-- TABLA -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Contacto</th>
                <th>Descripcion</th>
                <th>Estado</th>
                <th>Operario</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <tr v-if="tareasFiltradas.length === 0">
                <td colspan="7" style="text-align:center">No hay tareas</td>
            </tr>
            <tr v-for="t in tareasFiltradas" :key="t.id">
                <td>@{{ t.id }}</td>
                <td>@{{ t.persona_contacto }}</td>
                <td>@{{ t.descripcion }}</td>
                <td><span :class="'badge-' + t.estado">@{{ estados[t.estado] || t.estado }}</span></td>
                <td>@{{ t.operario_nombre || '-' }}</td>
                <td>@{{ t.fecha_realizacion || '-' }}</td>
                <td>
                    <button @click="abrirModalEditar(t)">Editar</button>
                    <button @click="confirmarBorrar(t)" style="color:red; margin-left:5px">Borrar</button>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- MODAL CREAR/EDITAR -->
    <div class="modal-overlay" :class="{ active: modalAbierto }">
        <div class="modal-box">
            <h3>@{{ modoEdicion ? 'Editar tarea' : 'Nueva tarea' }}</h3>

            <div class="form-group">
                <label>Cliente</label>
                <select v-model="form.cliente_id">
                    <option value="">-- Selecciona cliente --</option>
                    <option v-for="c in clientes" :key="c.id" :value="c.id">@{{ c.nombre }}</option>
                </select>
            </div>

            <div class="form-group">
                <label>Persona de contacto *</label>
                <input v-model="form.persona_contacto" :class="{ error: errores.persona_contacto }">
                <div class="error-msg" v-if="errores.persona_contacto">@{{ errores.persona_contacto }}</div>
            </div>

            <div class="form-group">
                <label>Telefono</label>
                <input v-model="form.telefono" :class="{ error: errores.telefono }">
                <div class="error-msg" v-if="errores.telefono">@{{ errores.telefono }}</div>
            </div>

            <div class="form-group">
                <label>Email *</label>
                <input v-model="form.email" type="email" :class="{ error: errores.email }">
                <div class="error-msg" v-if="errores.email">@{{ errores.email }}</div>
            </div>

            <div class="form-group">
                <label>Descripcion *</label>
                <textarea v-model="form.descripcion" rows="3" :class="{ error: errores.descripcion }"></textarea>
                <div class="error-msg" v-if="errores.descripcion">@{{ errores.descripcion }}</div>
            </div>

            <div class="form-group">
                <label>Direccion</label>
                <input v-model="form.direccion">
            </div>

            <div class="form-group">
                <label>Poblacion</label>
                <input v-model="form.poblacion">
            </div>

            <div class="form-group">
                <label>Codigo postal</label>
                <input v-model="form.codigo_postal" maxlength="5" :class="{ error: errores.codigo_postal }">
                <div class="error-msg" v-if="errores.codigo_postal">@{{ errores.codigo_postal }}</div>
            </div>

            <div class="form-group">
                <label>Provincia</label>
                <select v-model="form.provincia">
                    <option value="">-- Selecciona --</option>
                    <option v-for="p in provincias" :key="p.id" :value="p.id">@{{ p.nombre }}</option>
                </select>
            </div>

            <div class="form-group">
                <label>Estado</label>
                <select v-model="form.estado">
                    <option value="P">Pendiente</option>
                    <option value="B">Borrador</option>
                    <option value="R">Realizada</option>
                    <option value="C">Cancelada</option>
                </select>
            </div>

            <div class="form-group">
                <label>Operario *</label>
                <select v-model="form.operario_id" :class="{ error: errores.operario_id }">
                    <option value="">-- Selecciona operario --</option>
                    <option v-for="o in operarios" :key="o.id" :value="o.id">@{{ o.nombre }}</option>
                </select>
                <div class="error-msg" v-if="errores.operario_id">@{{ errores.operario_id }}</div>
            </div>

            <div class="form-group">
                <label>Fecha de realizacion</label>
                <input v-model="form.fecha_realizacion" type="date">
            </div>

            <div class="form-group">
                <label>Anotaciones previas</label>
                <textarea v-model="form.anotaciones_antes" rows="2"></textarea>
            </div>

            <div class="btn-group">
                <button @click="cerrarModal">Cancelar</button>
                <button @click="guardarTarea">@{{ modoEdicion ? 'Actualizar' : 'Guardar' }}</button>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMAR BORRAR -->
    <div class="modal-overlay" :class="{ active: modalBorrarAbierto }">
        <div class="modal-box" style="width:400px">
            <h3>Confirmar borrado</h3>
            <p>Seguro que quieres borrar la tarea de <strong>@{{ tareaABorrar ? tareaABorrar.persona_contacto : '' }}</strong>?</p>
            <div class="btn-group">
                <button @click="modalBorrarAbierto = false">Cancelar</button>
                <button @click="borrarTarea" style="background:red; color:white">Borrar</button>
            </div>
        </div>
    </div>

</div>

<script>
const { createApp, ref, computed, onMounted } = Vue;

createApp({
    setup() {
        const BASE = '<?= miurl("") ?>';
        const CSRF = '<?= csrf_token() ?>';

        const tareas             = ref([]);
        const operarios          = ref([]);
        const clientes           = ref([]);
        const provincias         = ref([]);
        const busqueda           = ref('');
        const modalAbierto       = ref(false);
        const modalBorrarAbierto = ref(false);
        const modoEdicion        = ref(false);
        const idEditando         = ref(null);
        const tareaABorrar       = ref(null);
        const msgOk              = ref('');
        const errores            = ref({});

        const estados = { P: 'Pendiente', R: 'Realizada', C: 'Cancelada', B: 'Borrador' };

        const formVacio = () => ({
            cliente_id: '', persona_contacto: '', telefono: '', email: '',
            descripcion: '', direccion: '', poblacion: '', codigo_postal: '',
            provincia: '', estado: 'P', operario_id: '',
            fecha_realizacion: '', anotaciones_antes: '',
        });

        const form = ref(formVacio());

        const cargarTareas = () => {
            axios.get(BASE + 'api/tareas')
                .then(res => tareas.value = res.data)
                .catch(() => alert('Error cargando tareas'));
        };

        const cargarOpciones = () => {
            axios.get(BASE + 'api/tareas/opciones')
                .then(res => {
                    operarios.value  = res.data.operarios;
                    clientes.value   = res.data.clientes;
                    provincias.value = res.data.provincias;
                });
        };

        onMounted(() => {
            cargarTareas();
            cargarOpciones();
        });

        const tareasFiltradas = computed(() => {
            if (!busqueda.value) return tareas.value;
            const b = busqueda.value.toLowerCase();
            return tareas.value.filter(t =>
                (t.persona_contacto || '').toLowerCase().includes(b) ||
                (t.descripcion      || '').toLowerCase().includes(b) ||
                (t.operario_nombre  || '').toLowerCase().includes(b)
            );
        });

        const abrirModalCrear = () => {
            modoEdicion.value  = false;
            idEditando.value   = null;
            form.value         = formVacio();
            errores.value      = {};
            modalAbierto.value = true;
        };

        const abrirModalEditar = (t) => {
            modoEdicion.value = true;
            idEditando.value  = t.id;
            errores.value     = {};
            form.value = {
                cliente_id:        t.cliente_id        || '',
                persona_contacto:  t.persona_contacto  || '',
                telefono:          t.telefono          || '',
                email:             t.email             || '',
                descripcion:       t.descripcion       || '',
                direccion:         t.direccion         || '',
                poblacion:         t.poblacion         || '',
                codigo_postal:     t.codigo_postal     || '',
                provincia:         t.provincia         || '',
                estado:            t.estado            || 'P',
                operario_id:       t.operario_id       || '',
                fecha_realizacion: t.fecha_realizacion || '',
                anotaciones_antes: t.anotaciones_antes || '',
            };
            modalAbierto.value = true;
        };

        const cerrarModal = () => {
            modalAbierto.value = false;
            errores.value      = {};
        };

        const validar = () => {
            const e = {};
            if (!form.value.persona_contacto.trim()) e.persona_contacto = 'Obligatorio';
            if (!form.value.descripcion.trim())      e.descripcion      = 'Obligatorio';
            if (!form.value.email.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.value.email)) {
                e.email = 'Email obligatorio y valido';
            }
            if (form.value.codigo_postal && !/^\d{5}$/.test(form.value.codigo_postal)) {
                e.codigo_postal = 'Debe tener 5 digitos';
            }
            if (form.value.telefono && !/^[\d\s\-\+\(\)]+$/.test(form.value.telefono)) {
                e.telefono = 'Formato invalido';
            }
            if (!form.value.operario_id) e.operario_id = 'Debes asignar un operario';
            errores.value = e;
            return Object.keys(e).length === 0;
        };

        const guardarTarea = () => {
            if (!validar()) return;

            const datos = Object.assign({}, form.value, { _token: CSRF });
            const url   = modoEdicion.value
                ? BASE + 'api/tareas/' + idEditando.value
                : BASE + 'api/tareas';

            axios.post(url, datos)
                .then(res => {
                    cerrarModal();
                    cargarTareas();
                    mostrarOk(res.data.mensaje);
                })
                .catch(err => {
                    if (err.response && err.response.status === 422) {
                        errores.value = err.response.data.errores;
                    } else {
                        alert('Error al guardar');
                    }
                });
        };

        const confirmarBorrar = (t) => {
            tareaABorrar.value       = t;
            modalBorrarAbierto.value = true;
        };

        const borrarTarea = () => {
            axios.post(BASE + 'api/tareas/' + tareaABorrar.value.id + '/borrar', { _token: CSRF })
                .then(res => {
                    modalBorrarAbierto.value = false;
                    cargarTareas();
                    mostrarOk(res.data.mensaje);
                })
                .catch(() => alert('Error al borrar'));
        };

        const mostrarOk = (msg) => {
            msgOk.value = msg;
            setTimeout(() => msgOk.value = '', 3000);
        };

        return {
            tareas, tareasFiltradas, operarios, clientes, provincias,
            busqueda, modalAbierto, modalBorrarAbierto, modoEdicion,
            tareaABorrar, msgOk, errores, form, estados,
            abrirModalCrear, abrirModalEditar, cerrarModal,
            guardarTarea, confirmarBorrar, borrarTarea,
        };
    }
}).mount('#app-tareas');
</script>

@endsection