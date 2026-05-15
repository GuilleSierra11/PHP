<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Incidencias – Nosecaen S.L.</title>
    <link rel="stylesheet" href="<?= miurl('css/app.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header>
    <h1><i class="fa-solid fa-elevator"></i> Nosecaen S.L.</h1>

    <nav>
        <!-- Siempre visible -->
        <a href="<?= miurl('tareas') ?>"><i class="fa fa-list"></i> Tareas</a>

        <?php if(isset($_SESSION['user'])): ?>

            <?php if($_SESSION['user']['rol'] === 'A'): ?>
                <!-- Solo admin -->
                <a href="<?= miurl('tareas/crear') ?>"><i class="fa fa-plus"></i> Nueva tarea</a>
                <a href="<?= miurl('tareas-vue') ?>"><i class="fa fa-circle-nodes"></i> Tareas Vue</a>
                <a href="<?= miurl('empleados') ?>"><i class="fa fa-users"></i> Empleados</a>
                <a href="<?= miurl('clientes') ?>"><i class="fa fa-building"></i> Clientes</a>
                <a href="<?= miurl('clientes-js') ?>"><i class="fa fa-bolt"></i> Clientes JS</a>
                <a href="<?= miurl('cuotas') ?>"><i class="fa fa-file-invoice-dollar"></i> Cuotas</a>
                <a href="<?= miurl('cuotas-inertia') ?>"><i class="fa fa-layer-group"></i> Cuotas Inertia</a>
            <?php endif; ?>

            <!-- Perfil propio (todos los empleados) -->
            <a href="<?= miurl('empleados/perfil') ?>">
                <i class="fa fa-user"></i>
                <?= htmlspecialchars($_SESSION['user']['nombre']) ?>
                (<?= $_SESSION['user']['rol'] === 'A' ? 'Admin' : 'Operario' ?>)
            </a>
            <a href="<?= miurl('logout') ?>"><i class="fa fa-sign-out-alt"></i> Salir</a>

        <?php else: ?>
            <a href="<?= miurl('login') ?>"><i class="fa fa-sign-in-alt"></i> Login</a>
        <?php endif; ?>
    </nav>
</header>

<main>
    @yield('contenido')
</main>

<footer>
    Gestión de Incidencias – DAW DWES
</footer>

</body>
</html>