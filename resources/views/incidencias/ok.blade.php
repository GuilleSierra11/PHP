@extends('layouts.app')
@section('contenido')
<div style="text-align:center; padding:40px">
    <i class="fa fa-check-circle" style="font-size:60px; color:green"></i>
    <h2>Incidencia registrada correctamente</h2>
    <p>Hemos recibido tu incidencia. Un técnico será asignado y se pondrá en contacto contigo.</p>
    <a href="<?= miurl('incidencias') ?>">Registrar otra incidencia</a>
</div>
@endsection
