<template>
    <AppLayout>
        <h2>Gestion de Cuotas (Vue + Inertia + Vite)</h2>

        <div v-if="msgOk" style="background:#d4edda; color:#155724; padding:10px; border-radius:4px; margin-bottom:15px">
            {{ msgOk }}
        </div>

        <button @click="abrirModalCrear" style="margin-bottom:15px; padding:8px 16px; background:#0052cc; color:white; border:none; border-radius:4px; cursor:pointer">
            + Nueva cuota
        </button>

        <!-- BUSCADOR -->
        <input v-model="busqueda" placeholder="Buscar..." style="margin-bottom:10px; padding:8px; width:250px; margin-left:10px; border:1px solid #ccc; border-radius:4px">

        <!-- TABLA -->
        <table style="width:100%; border-collapse:collapse">
            <thead>
                <tr style="background:#0052cc; color:white">
                    <th style="padding:8px 12px; text-align:left">ID</th>
                    <th style="padding:8px 12px; text-align:left">Cliente</th>
                    <th style="padding:8px 12px; text-align:left">Concepto</th>
                    <th style="padding:8px 12px; text-align:left">Emision</th>
                    <th style="padding:8px 12px; text-align:left">Importe</th>
                    <th style="padding:8px 12px; text-align:left">Pagada</th>
                    <th style="padding:8px 12px; text-align:left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-if="cuotasFiltradas.length === 0">
                    <td colspan="7" style="text-align:center; padding:20px">No hay cuotas</td>
                </tr>
                <tr v-for="(c, i) in cuotasFiltradas" :key="c.id" :style="{ background: i % 2 === 0 ? '#f5f5f5' : 'white' }">
                    <td style="padding:8px 12px">{{ c.id }}</td>
                    <td style="padding:8px 12px">{{ c.cliente_nombre }}</td>
                    <td style="padding:8px 12px">{{ c.concepto }}</td>
                    <td style="padding:8px 12px">{{ c.fecha_emision }}</td>
                    <td style="padding:8px 12px">{{ parseFloat(c.importe).toFixed(2) }} €</td>
                    <td style="padding:8px 12px">
                        <span :style="{ color: c.pagada ? 'green' : 'red' }">{{ c.pagada ? 'Si' : 'No' }}</span>
                    </td>
                    <td style="padding:8px 12px">
                        <button @click="abrirModalEditar(c)" style="padding:4px 8px; margin-right:5px">Editar</button>
                        <button @click="confirmarBorrar(c)" style="padding:4px 8px; color:red">Borrar</button>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- MODAL CREAR/EDITAR -->
        <div v-if="modalAbierto" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); display:flex; justify-content:center; align-items:center; z-index:1000">
            <div style="background:white; padding:30px; border-radius:8px; width:500px; max-width:95%; max-height:90vh; overflow-y:auto">
                <h3 style="margin-top:0">{{ modoEdicion ? 'Editar cuota' : 'Nueva cuota' }}</h3>

                <div style="margin-bottom:12px">
                    <label style="display:block; font-weight:bold; margin-bottom:4px">Cliente *</label>
                    <select v-model="form.cliente_id" :style="{ border: errores.cliente_id ? '1px solid red' : '1px solid #ccc', width:'100%', padding:'8px', borderRadius:'4px' }">
                        <option value="">-- Selecciona cliente --</option>
                        <option v-for="c in clientes" :key="c.id" :value="c.id">{{ c.nombre }}</option>
                    </select>
                    <div v-if="errores.cliente_id" style="color:red; font-size:12px">{{ errores.cliente_id }}</div>
                </div>

                <div style="margin-bottom:12px">
                    <label style="display:block; font-weight:bold; margin-bottom:4px">Concepto *</label>
                    <input v-model="form.concepto" :style="{ border: errores.concepto ? '1px solid red' : '1px solid #ccc', width:'100%', padding:'8px', borderRadius:'4px', boxSizing:'border-box' }">
                    <div v-if="errores.concepto" style="color:red; font-size:12px">{{ errores.concepto }}</div>
                </div>

                <div style="margin-bottom:12px">
                    <label style="display:block; font-weight:bold; margin-bottom:4px">Fecha emision</label>
                    <input type="date" v-model="form.fecha_emision" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box">
                </div>

                <div style="margin-bottom:12px">
                    <label style="display:block; font-weight:bold; margin-bottom:4px">Importe (€) *</label>
                    <input type="number" step="0.01" v-model="form.importe" :style="{ border: errores.importe ? '1px solid red' : '1px solid #ccc', width:'100%', padding:'8px', borderRadius:'4px', boxSizing:'border-box' }">
                    <div v-if="errores.importe" style="color:red; font-size:12px">{{ errores.importe }}</div>
                </div>

                <div style="margin-bottom:12px">
                    <label style="display:block; font-weight:bold; margin-bottom:4px">Pagada</label>
                    <select v-model="form.pagada" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px">
                        <option value="0">No</option>
                        <option value="1">Si</option>
                    </select>
                </div>

                <div style="margin-bottom:12px">
                    <label style="display:block; font-weight:bold; margin-bottom:4px">Fecha de pago</label>
                    <input type="date" v-model="form.fecha_pago" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box">
                </div>

                <div style="margin-bottom:12px">
                    <label style="display:block; font-weight:bold; margin-bottom:4px">Notas</label>
                    <textarea v-model="form.notas" rows="3" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box"></textarea>
                </div>

                <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:20px">
                    <button @click="cerrarModal" style="padding:8px 16px">Cancelar</button>
                    <button @click="guardarCuota" style="padding:8px 16px; background:#0052cc; color:white; border:none; border-radius:4px; cursor:pointer">
                        {{ modoEdicion ? 'Actualizar' : 'Guardar' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL CONFIRMAR BORRAR -->
        <div v-if="modalBorrarAbierto" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); display:flex; justify-content:center; align-items:center; z-index:1000">
            <div style="background:white; padding:30px; border-radius:8px; width:400px">
                <h3 style="margin-top:0">Confirmar borrado</h3>
                <p>Seguro que quieres borrar la cuota <strong>{{ cuotaABorrar ? cuotaABorrar.concepto : '' }}</strong>?</p>
                <div style="display:flex; gap:10px; justify-content:flex-end">
                    <button @click="modalBorrarAbierto = false" style="padding:8px 16px">Cancelar</button>
                    <button @click="borrarCuota" style="padding:8px 16px; background:red; color:white; border:none; border-radius:4px; cursor:pointer">Borrar</button>
                </div>
            </div>
        </div>

    </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import AppLayout from '../Layouts/AppLayout.vue';

const BASE = '/proyectophp/proyecto/public/';

const cuotas             = ref([]);
const clientes           = ref([]);
const busqueda           = ref('');
const modalAbierto       = ref(false);
const modalBorrarAbierto = ref(false);
const modoEdicion        = ref(false);
const idEditando         = ref(null);
const cuotaABorrar       = ref(null);
const msgOk              = ref('');
const errores            = ref({});

const formVacio = () => ({
    cliente_id: '', concepto: '', fecha_emision: new Date().toISOString().slice(0,10),
    importe: '', pagada: '0', fecha_pago: '', notas: ''
});

const form = ref(formVacio());

// Obtener CSRF del meta tag de Laravel
const getCsrf = () => document.querySelector('meta[name="csrf-token"]') 
    ? document.querySelector('meta[name="csrf-token"]').content 
    : '';

const cargarCuotas = () => {
    axios.get(BASE + 'api/cuotas')
        .then(res => cuotas.value = res.data)
        .catch(() => alert('Error cargando cuotas'));
};

const cargarClientes = () => {
    axios.get(BASE + 'api/clientes')
        .then(res => clientes.value = res.data)
        .catch(() => alert('Error cargando clientes'));
};

onMounted(() => {
    cargarCuotas();
    cargarClientes();
});

const cuotasFiltradas = computed(() => {
    if (!busqueda.value) return cuotas.value;
    const b = busqueda.value.toLowerCase();
    return cuotas.value.filter(c =>
        (c.concepto        || '').toLowerCase().includes(b) ||
        (c.cliente_nombre  || '').toLowerCase().includes(b)
    );
});

const abrirModalCrear = () => {
    modoEdicion.value  = false;
    idEditando.value   = null;
    form.value         = formVacio();
    errores.value      = {};
    modalAbierto.value = true;
};

const abrirModalEditar = (c) => {
    modoEdicion.value = true;
    idEditando.value  = c.id;
    errores.value     = {};
    form.value = {
        cliente_id:    c.cliente_id    || '',
        concepto:      c.concepto      || '',
        fecha_emision: c.fecha_emision || '',
        importe:       c.importe       || '',
        pagada:        c.pagada        || '0',
        fecha_pago:    c.fecha_pago    || '',
        notas:         c.notas         || '',
    };
    modalAbierto.value = true;
};

const cerrarModal = () => {
    modalAbierto.value = false;
    errores.value      = {};
};

const validar = () => {
    const e = {};
    if (!form.value.cliente_id) e.cliente_id = 'Selecciona un cliente';
    if (!form.value.concepto.trim()) e.concepto = 'El concepto es obligatorio';
    if (!form.value.importe || isNaN(parseFloat(form.value.importe))) {
        e.importe = 'El importe debe ser un numero';
    }
    errores.value = e;
    return Object.keys(e).length === 0;
};

const guardarCuota = () => {
    if (!validar()) return;

    const datos = Object.assign({}, form.value, { _token: getCsrf() });
    const url   = modoEdicion.value
        ? BASE + 'api/cuotas/' + idEditando.value
        : BASE + 'api/cuotas';

    axios.post(url, datos)
        .then(res => {
            cerrarModal();
            cargarCuotas();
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

const confirmarBorrar = (c) => {
    cuotaABorrar.value       = c;
    modalBorrarAbierto.value = true;
};

const borrarCuota = () => {
    axios.post(BASE + 'api/cuotas/' + cuotaABorrar.value.id + '/borrar', { _token: getCsrf() })
        .then(res => {
            modalBorrarAbierto.value = false;
            cargarCuotas();
            mostrarOk(res.data.mensaje);
        })
        .catch(() => alert('Error al borrar'));
};

const mostrarOk = (msg) => {
    msgOk.value = msg;
    setTimeout(() => msgOk.value = '', 3000);
};
</script>
