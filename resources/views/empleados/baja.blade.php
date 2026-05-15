@extends('layouts.app')
@section('contenido')
<h2>Dar de baja empleado</h2>

<p>Seguro que quieres dar de baja a <strong><?= htmlspecialchars($e['nombre']) ?></strong>?</p>

<form action="<?= miurl("empleados/{$e['id']}/baja_confirmada") ?>" method="post">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">
    <button type="submit">Confirmar baja</button>
    <a href="<?= miurl('empleados') ?>">Cancelar</a>
</form>
@endsection
