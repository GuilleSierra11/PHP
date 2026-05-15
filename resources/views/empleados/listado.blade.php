@extends('layouts.app')
@section('contenido')
<h2>Empleados</h2>

<a href="<?= miurl('empleados/crear') ?>">+ Nuevo empleado</a>
<br><br>

<table>
    <tr>
        <th>DNI</th><th>Usuario</th><th>Nombre</th><th>Correo</th>
        <th>Telefono</th><th>Tipo</th><th>Activo</th><th>Acciones</th>
    </tr>
    <?php foreach($empleados as $e): ?>
    <tr>
        <td><?= htmlspecialchars($e['dni']) ?></td>
        <td><?= htmlspecialchars($e['usuario']) ?></td>
        <td><?= htmlspecialchars($e['nombre']) ?></td>
        <td><?= htmlspecialchars($e['correo']) ?></td>
        <td><?= htmlspecialchars($e['telefono'] ?? '-') ?></td>
        <td><?= $e['tipo'] === 'A' ? 'Admin' : 'Operario' ?></td>
        <td><?= $e['activo'] ? 'Si' : 'No' ?></td>
        <td>
            <a href="<?= miurl("empleados/{$e['id']}/editar") ?>">Editar</a> |
            <?php if($e['activo']): ?>
            <a href="<?= miurl("empleados/{$e['id']}/baja") ?>">Dar de baja</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
@endsection
