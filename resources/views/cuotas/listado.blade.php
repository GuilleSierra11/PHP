@extends('layouts.app')
@section('contenido')

<h2><i class="fa fa-file-invoice-dollar"></i> Cuotas</h2>

<?php if(!empty($_GET['remesa'])): ?>
    <div class="ok">Remesa generada: <?= intval($_GET['remesa']) ?> cuotas creadas.</div>
<?php endif; ?>
<?php if(!empty($_GET['enviado'])): ?>
    <div class="ok">Factura enviada por correo correctamente.</div>
<?php endif; ?>
<?php if(!empty($_GET['error'])): ?>
    <div class="errores">Error: <?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div style="margin-bottom:15px">
    <a href="<?= miurl('cuotas/crear') ?>" class="btn"><i class="fa fa-plus"></i> Nueva cuota</a>
    <a href="<?= miurl('cuotas/remesa') ?>" class="btn"><i class="fa fa-calendar-alt"></i> Generar remesa mensual</a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Cliente</th>
        <th>Concepto</th>
        <th>Emision</th>
        <th>Importe (moneda local)</th>
        <th>Importe en EUR</th>
        <th>Pagada</th>
        <th>Fecha pago</th>
        <th>Acciones</th>
    </tr>
    <?php foreach($cuotas as $q): ?>
    <tr>
        <td><?= $q['id'] ?></td>
        <td><?= htmlspecialchars($q['cliente_nombre']) ?></td>
        <td><?= htmlspecialchars($q['concepto']) ?></td>
        <td><?= $q['fecha_emision'] ?></td>
        <td><?= number_format($q['importe'], 2) ?> <?= htmlspecialchars($q['moneda'] ?? 'EUR') ?></td>
        <td>
            <?php if($q['importe_euros'] !== null): ?>
                <strong><?= number_format($q['importe_euros'], 2) ?> EUR</strong>
            <?php else: ?>
                <span style="color:#999">-</span>
            <?php endif; ?>
        </td>
        <td><?= $q['pagada'] ? '<span style="color:green">Si</span>' : '<span style="color:red">No</span>' ?></td>
        <td><?= $q['fecha_pago'] ?? '-' ?></td>
        <td>
            <a href="<?= miurl("cuotas/{$q['id']}/editar") ?>"><i class="fa fa-edit"></i></a> |
            <a href="<?= miurl("cuotas/{$q['id']}/factura") ?>" target="_blank"><i class="fa fa-file-pdf"></i> PDF</a> |
            <form action="<?= miurl("cuotas/{$q['id']}/enviar") ?>" method="post" style="display:inline">
                <input type="hidden" name="_token" value="<?= csrf_token() ?>">
                <button type="submit" class="btn-link"><i class="fa fa-envelope"></i> Enviar</button>
            </form>
            <?php if(!$q['pagada']): ?>
            |
            <form action="<?= miurl("cuotas/{$q['id']}/pagar") ?>" method="post" style="display:inline">
                <input type="hidden" name="_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="fecha_pago" value="<?= date('Y-m-d') ?>">
                <button type="submit" class="btn-link" title="Marcar como pagada y convertir a EUR">
                    <i class="fa fa-check"></i> Pagar
                </button>
            </form>
            <?php endif; ?>
            |
            <a href="<?= miurl("cuotas/{$q['id']}/borrar") ?>"><i class="fa fa-trash"></i></a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

@endsection