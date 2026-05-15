@extends('layouts.app')
@section('contenido')
<h2>Nuevo empleado</h2>

<?php if(!empty($errores)): ?>
    <div class="errores"><ul>
        <?php foreach($errores as $m): ?><li><?= htmlspecialchars($m) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>

<form action="<?= miurl('empleados/guardar') ?>" method="post">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">

    <label>DNI: *</label><br>
    <input type="text" name="dni" value="<?= htmlspecialchars($old['dni'] ?? '') ?>" required><br><br>

    <label>Usuario: *</label><br>
    <input type="text" name="usuario" value="<?= htmlspecialchars($old['usuario'] ?? '') ?>" required><br><br>

    <label>Nombre: *</label><br>
    <input type="text" name="nombre" value="<?= htmlspecialchars($old['nombre'] ?? '') ?>" required><br><br>

    <label>Correo: *</label><br>
    <input type="email" name="correo" value="<?= htmlspecialchars($old['correo'] ?? '') ?>" required><br><br>

    <label>Telefono:</label><br>
    <input type="text" name="telefono" value="<?= htmlspecialchars($old['telefono'] ?? '') ?>"><br><br>

    <label>Direccion:</label><br>
    <input type="text" name="direccion" value="<?= htmlspecialchars($old['direccion'] ?? '') ?>"><br><br>

    <label>Fecha alta:</label><br>
    <input type="date" name="fecha_alta" value="<?= $old['fecha_alta'] ?? date('Y-m-d') ?>"><br><br>

    <label>Tipo: *</label><br>
    <select name="tipo" required>
        <option value="O" <?= (($old['tipo'] ?? 'O') === 'O') ? 'selected' : '' ?>>Operario</option>
        <option value="A" <?= (($old['tipo'] ?? '') === 'A') ? 'selected' : '' ?>>Administrador</option>
    </select><br><br>

    <label>Contrasena: *</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Guardar</button>
    <a href="<?= miurl('empleados') ?>">Cancelar</a>
</form>
@endsection
