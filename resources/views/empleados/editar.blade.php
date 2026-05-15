@extends('layouts.app')
@section('contenido')
<h2>Editar empleado</h2>

<?php if(!empty($errores)): ?>
    <div class="errores"><ul>
        <?php foreach($errores as $m): ?><li><?= htmlspecialchars($m) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>

<form action="<?= miurl("empleados/{$e['id']}/actualizar") ?>" method="post">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">

    <label>DNI: *</label><br>
    <input type="text" name="dni" value="<?= htmlspecialchars($old['dni'] ?? $e['dni']) ?>" required><br><br>

    <label>Usuario: *</label><br>
    <input type="text" name="usuario" value="<?= htmlspecialchars($old['usuario'] ?? $e['usuario']) ?>" required><br><br>

    <label>Nombre: *</label><br>
    <input type="text" name="nombre" value="<?= htmlspecialchars($old['nombre'] ?? $e['nombre']) ?>" required><br><br>

    <label>Correo: *</label><br>
    <input type="email" name="correo" value="<?= htmlspecialchars($old['correo'] ?? $e['correo']) ?>" required><br><br>

    <label>Telefono:</label><br>
    <input type="text" name="telefono" value="<?= htmlspecialchars($old['telefono'] ?? $e['telefono'] ?? '') ?>"><br><br>

    <label>Direccion:</label><br>
    <input type="text" name="direccion" value="<?= htmlspecialchars($old['direccion'] ?? $e['direccion'] ?? '') ?>"><br><br>

    <label>Fecha alta:</label><br>
    <input type="date" name="fecha_alta" value="<?= $old['fecha_alta'] ?? $e['fecha_alta'] ?>"><br><br>

    <label>Tipo: *</label><br>
    <select name="tipo" required>
        <option value="O" <?= (($old['tipo'] ?? $e['tipo']) === 'O') ? 'selected' : '' ?>>Operario</option>
        <option value="A" <?= (($old['tipo'] ?? $e['tipo']) === 'A') ? 'selected' : '' ?>>Administrador</option>
    </select><br><br>

    <label>Nueva contrasena (dejar en blanco para no cambiar):</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit">Guardar</button>
    <a href="<?= miurl('empleados') ?>">Cancelar</a>
</form>
@endsection
