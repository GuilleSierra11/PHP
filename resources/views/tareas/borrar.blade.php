@extends('layouts.app')

@section('contenido')

<h2>¿Eliminar la tarea #<?= $t['id'] ?>?</h2>

<p><b>Descripción:</b> <?= $t['descripcion'] ?></p>
<p><b>Contacto:</b> <?= $t['persona_contacto'] ?></p>

<form method="POST" action="<?= miurl("tareas/{$t['id']}/borrar_confirmado") ?>">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">
    <button type="submit">Sí, borrar</button>
</form>

<br>
<a href="<?= miurl('tareas') ?>">Cancelar</a>

@endsection
