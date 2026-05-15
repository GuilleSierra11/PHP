@extends('layouts.app')
@section('contenido')
<h2>Dar de baja cliente</h2>
<p>¿Seguro que deseas dar de baja a <strong><?= htmlspecialchars($c['nombre']) ?></strong> (<?= htmlspecialchars($c['cif']) ?>)?</p>
<form action="<?= miurl("clientes/{$c['id']}/baja_confirmada") ?>" method="post">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">
    <button type="submit" class="btn-danger"><i class="fa fa-ban"></i> Confirmar baja</button>
    <a href="<?= miurl('clientes') ?>">Cancelar</a>
</form>
@endsection
