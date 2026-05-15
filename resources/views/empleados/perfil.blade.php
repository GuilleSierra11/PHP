@extends('layouts.app')
@section('contenido')
<h2>Mi perfil</h2>

<?php if(!empty($errores)): ?>
    <div class="errores"><ul>
        <?php foreach($errores as $m): ?><li><?= htmlspecialchars($m) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>

<?php if($e): ?>
<form action="<?= miurl('empleados/perfil/guardar') ?>" method="post">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">

    <label>Nombre:</label><br>
    <input type="text" value="<?= htmlspecialchars($e['nombre']) ?>" disabled><br><br>

    <label>Correo: *</label><br>
    <input type="email" name="correo" value="<?= htmlspecialchars($e['correo']) ?>" required><br><br>

    <label>Fecha alta:</label><br>
    <input type="date" name="fecha_alta" value="<?= $e['fecha_alta'] ?>"><br><br>

    <button type="submit">Guardar</button>
</form>
<?php else: ?>
    <p>No se encontro el perfil del empleado.</p>
<?php endif; ?>
@endsection
