@extends('layouts.app')
@section('contenido')
<h2><i class="fa fa-calendar-alt"></i> Generar remesa mensual</h2>

<?php if(!empty($error)): ?>
    <div class="errores"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<p>Esta acción creará una cuota para <strong>todos los clientes activos</strong>
   usando su importe de cuota mensual configurado.</p>

<form action="<?= miurl('cuotas/remesa/guardar') ?>" method="post">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">

    <label>Concepto: *</label><br>
    <input type="text" name="concepto"
           value="Cuota mantenimiento <?= date('F Y') ?>"
           required style="width:350px"><br><br>

    <label>Fecha de emisión:</label><br>
    <input type="date" name="fecha_emision" value="<?= date('Y-m-d') ?>"><br><br>

    <button type="submit"><i class="fa fa-bolt"></i> Generar remesa</button>
    <a href="<?= miurl('cuotas') ?>">Cancelar</a>
</form>
@endsection
