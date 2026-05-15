@extends('layouts.app')

@section('contenido')

<h2>Completar tarea #<?= $t['id'] ?></h2>

<form method="POST" action="<?= miurl("tareas/{$t['id']}/completar_guardar") ?>" enctype="multipart/form-data">
<!-- ------------------------------------------------------------------ -->
<!-- CORRECCIÓN CSRF: Usar el helper csrf_token() para evitar el error 419 -->
<input type="hidden" name="_token" value="<?= csrf_token() ?>">
 <!-- ------------------------------------------------------------------ -->

    <p><b>Descripción:</b> <?= $t['descripcion'] ?></p>

    <label>Estado</label><br>
    <input type="radio" name="estado" value="R" <?= $t['estado']=='R' ? 'checked' : '' ?>> Realizada
    <input type="radio" name="estado" value="C" <?= $t['estado']=='C' ? 'checked' : '' ?>> Cancelada
    <input type="radio" name="estado" value="P" <?= $t['estado']=='P' ? 'checked' : '' ?>> Pendiente
    <br><br>

    <label>Fecha realización</label>
    <input type="date" name="fecha_realizacion" value="<?= $t['fecha_realizacion'] ?>"><br><br>

    <label>Anotaciones posteriores</label>
    <textarea name="anotaciones_despues"><?= $t['anotaciones_despues'] ?></textarea><br><br>

    <!-- Fichero resumen -->
    <label>Fichero resumen</label><br>
    <input type="file" name="fichero_resumen"><br>

    <?php if(!empty($t['fichero_resumen'])): ?>
        <a href="<?= miurl("uploads/tareas/{$t['id']}/{$t['fichero_resumen']}") ?>" target="_blank">Descargar actual</a><br>
    <?php endif; ?>

    <br>

    <!-- Fotos -->
    <label>Fotos</label><br>
    <input type="file" name="fotos[]" multiple accept="image/*"><br>

    <?php
    $fotos = !empty($t['fotos']) ? json_decode($t['fotos'], true) : [];
    if(!empty($fotos)): ?>
        <ul>
            <?php foreach($fotos as $i => $foto): ?>
                <li><a href="<?= miurl("uploads/tareas/{$t['id']}/{$foto}") ?>" target="_blank"><?= $foto ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <br>
    <button type="submit">Guardar</button>
</form>

<a href="<?= miurl("tareas") ?>">Volver al listado</a>

@endsection
