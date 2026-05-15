@extends('layouts.app')
@section('contenido')
<h2>Eliminar cuota</h2>
<p>¿Seguro que deseas eliminar la cuota <strong>"<?= htmlspecialchars($cuota['concepto']) ?>"</strong>
   del cliente <strong><?= htmlspecialchars($cuota['cliente_nombre']) ?></strong>?</p>
<form action="<?= miurl("cuotas/{$cuota['id']}/borrar_confirmado") ?>" method="post">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">
    <button type="submit" class="btn-danger"><i class="fa fa-trash"></i> Eliminar</button>
    <a href="<?= miurl('cuotas') ?>">Cancelar</a>
</form>
@endsection
