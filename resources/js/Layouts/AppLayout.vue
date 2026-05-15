<template>
    <div>
        <header style="background:#0052cc; padding:15px 20px; color:white; display:flex; justify-content:space-between; align-items:center">
            <h1 style="margin:0; font-size:20px">
                <i class="fa-solid fa-elevator"></i> Nosecaen S.L.
            </h1>
            <nav style="display:flex; gap:15px">
                <a href="/proyectophp/proyecto/public/tareas" style="color:white">Tareas</a>
                <a href="/proyectophp/proyecto/public/tareas-vue" style="color:white">Tareas Vue</a>
                <a href="/proyectophp/proyecto/public/empleados" style="color:white">Empleados</a>
                <a href="/proyectophp/proyecto/public/clientes" style="color:white">Clientes</a>
                <a href="/proyectophp/proyecto/public/clientes-js" style="color:white">Clientes JS</a>
                <a href="/proyectophp/proyecto/public/cuotas-inertia" style="color:white">Cuotas Inertia</a>
                <a href="/proyectophp/proyecto/public/cuotas" style="color:white">Cuotas</a>
                <a href="/proyectophp/proyecto/public/logout" style="color:white">Salir</a>
            </nav>
        </header>
        <main style="padding:20px">
            <slot />
        </main>
        <footer style="text-align:center; padding:10px; color:#666">
            Gestion de Incidencias - DAW DWES
        </footer>
    </div>
</template>

<script setup>
</script>
