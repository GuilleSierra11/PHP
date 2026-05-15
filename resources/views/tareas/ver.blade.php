@extends('layouts.app')

@section('contenido')

<h2>Detalle de tarea #{{ $t['id'] }}</h2>

<p><b>NIF:</b> {{ $t['nif'] }}</p>
<p><b>Contacto:</b> {{ $t['persona_contacto'] }}</p>
<p><b>Teléfono:</b> {{ $t['telefono'] }}</p>
<p><b>Email:</b> {{ $t['email'] }}</p>
<p><b>Descripción:</b> {{ $t['descripcion'] }}</p>
<p><b>Dirección:</b> {{ $t['direccion'] }}</p>
<p><b>Población:</b> {{ $t['poblacion'] }}</p>
<p><b>Código postal:</b> {{ $t['codigo_postal'] }}</p>
<p><b>Provincia:</b> {{ $provincia }}</p>
<p><b>Estado:</b> {{ $t['estado'] }}</p>
<p><b>Fecha creación:</b> {{ $t['fecha_creacion'] }}</p>
<p><b>Fecha realización:</b> {{ $t['fecha_realizacion'] }}</p>
<p><b>Operario:</b> {{ $t['operario'] }}</p>
<p><b>Anotaciones antes:</b> {{ $t['anotaciones_antes'] }}</p>
<p><b>Anotaciones después:</b> {{ $t['anotaciones_despues'] }}</p>

{{-- Resumen --}}
@if(!empty($t['fichero_resumen']))
    <p><b>Resumen:</b> 
        <a href="{{ miurl("tareas/{$t['id']}/descargar_resumen") }}">
            Descargar resumen
        </a>
    </p>
@endif

{{-- Fotos --}}
@if(!empty($fotos))
    <b>Fotos</b><br><br>

    @foreach($fotos as $i => $f)

        @php
            $url = miurl("tareas/{$t['id']}/descargar_foto/$i");
            $esImagen = preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $f);
        @endphp

        <div style="margin-bottom: 15px;">
            <p><b>{{ $f }}</b></p>

           @if($esImagen)
    <img src="{{ url('storage/adjuntos/fotos/' . $url) }}"
         alt="Foto {{ $i }}"
         style="max-width: 300px; border: 1px solid #ccc; display: block; margin-bottom: 5px;">
@endif

            <a href="{{ $url }}">Descargar</a>
        </div>

    @endforeach
@endif

<a href="{{ url('tareas') }}">Volver</a>

@endsection
