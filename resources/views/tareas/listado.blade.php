@extends('layouts.app')

@section('contenido')

<h2>Listado de tareas</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Descripción</th>
        <th>Contacto</th>
        <th>Fecha</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

    @foreach ($tareas as $t)
    <tr>
        <td><?= $t['id'] ?></td>
        <td><?= $t['descripcion'] ?></td>
        <td><?= $t['persona_contacto'] ?></td>
        <td><?= $t['fecha_realizacion'] ?></td>
        <td><?= $t['estado'] ?></td>
        <td>
            <a href="<?= miurl("tareas/{$t['id']}") ?>">Ver</a> |
            <a href="<?= miurl("tareas/{$t['id']}/editar") ?>">Editar</a> |
            <a href="<?= miurl("tareas/{$t['id']}/borrar") ?>">Borrar</a> |
            <a href="<?= miurl("tareas/{$t['id']}/completar") ?>">Completar</a>
        </td>
    </tr>
    @endforeach
</table>

@if(isset($pagination))
<div style="margin-top:20px">

    @php
        $cur = $pagination['currentPage'];
        $last = $pagination['lastPage'];
    @endphp

    @if($cur > 1)
        <a href="<?= miurl('tareas?page=1') ?>">Primera</a>
        <a href="<?= miurl('tareas?page=' . ($cur - 1)) ?>">Anterior</a>
    @endif

    Página <?= $cur ?> de <?= $last ?>

    @if($cur < $last)
        <a href="<?= miurl('tareas?page=' . ($cur + 1)) ?>">Siguiente</a>
        <a href="<?= miurl('tareas?page=' . $last) ?>">Última</a>
    @endif
</div>
@endif

@endsection
