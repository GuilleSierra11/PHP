@extends('layouts.app')
@section('contenido')
<h2><i class="fa fa-building"></i> Clientes</h2>

<a href="<?= miurl('clientes/crear') ?>" class="btn"><i class="fa fa-plus"></i> Nuevo cliente</a>
<br><br>

<table>
    <tr>
        <th>CIF</th><th>Nombre</th><th>Teléfono</th><th>Correo</th>
        <th>País</th><th>Moneda</th><th>Cuota</th><th>Acciones</th>
    </tr>
    <?php foreach($clientes as $c): ?>
    <tr>
        <td><?= htmlspecialchars($c['cif']) ?></td>
        <td><?= htmlspecialchars($c['nombre']) ?></td>
        <td><?= htmlspecialchars($c['telefono'] ?? '-') ?></td>
        <td><?= htmlspecialchars($c['correo'] ?? '-') ?></td>
        <td><?= htmlspecialchars($c['pais'] ?? '-') ?></td>
        <td><?= htmlspecialchars($c['moneda'] ?? 'EUR') ?></td>
        <td><?= number_format($c['importe_cuota'], 2) ?> <?= $c['moneda'] ?></td>
        <td>
            <a href="<?= miurl("clientes/{$c['id']}/editar") ?>"><i class="fa fa-edit"></i> Editar</a> |
            <a href="<?= miurl("clientes/{$c['id']}/baja") ?>"><i class="fa fa-ban"></i> Baja</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
@endsection
