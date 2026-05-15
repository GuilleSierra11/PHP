@extends('layouts.app')

@section('contenido')

<h2>Editar tarea #{{ $t['id'] }}</h2>

@if(!empty($errores))
    <div style="color:red; margin-bottom:20px;">
        <ul>
            @foreach($errores as $mensaje)
                <li>{{ $mensaje }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ url("tareas/{$t['id']}/actualizar") }}">
    @csrf

    <label>Cliente:</label><br>
    <select name="cliente_id">
        <option value="">-- Selecciona cliente --</option>
        <?php foreach($clientes as $c): ?>
            <option value="<?= $c['id'] ?>" <?= (old('cliente_id', $t['cliente_id']) == $c['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['nombre']) ?> (<?= htmlspecialchars($c['cif']) ?>)
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>NIF:</label><br>
    <input type="text" name="nif" value="{{ old('nif', $t['nif']) }}"><br><br>

    <label>Persona de contacto:</label><br>
    <input type="text" name="persona_contacto" value="{{ old('persona_contacto', $t['persona_contacto']) }}"><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono" value="{{ old('telefono', $t['telefono']) }}"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="{{ old('email', $t['email']) }}"><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion">{{ old('descripcion', $t['descripcion']) }}</textarea><br><br>

    <label>Dirección:</label><br>
    <input type="text" name="direccion" value="{{ old('direccion', $t['direccion']) }}"><br><br>

    <label>Población:</label><br>
    <input type="text" name="poblacion" value="{{ old('poblacion', $t['poblacion']) }}"><br><br>

    <label>Código postal:</label><br>
    <input type="text" name="codigo_postal" value="{{ old('codigo_postal', $t['codigo_postal']) }}"><br><br>

    <label>Provincia:</label><br>
    <select name="provincia">
        <option value="">-- Selecciona --</option>
        @foreach($provincias as $prov)
            <option value="{{ $prov['id'] }}"
                {{ old('provincia', $t['provincia']) == $prov['id'] ? 'selected' : '' }}>
                {{ $prov['nombre'] }}
            </option>
        @endforeach
    </select><br><br>

    <label>Estado:</label><br>
    <select name="estado">
        <option value="P" {{ old('estado', $t['estado'])=='P' ? 'selected' : '' }}>Pendiente</option>
        <option value="B" {{ old('estado', $t['estado'])=='B' ? 'selected' : '' }}>Borrador</option>
        <option value="R" {{ old('estado', $t['estado'])=='R' ? 'selected' : '' }}>Realizada</option>
        <option value="C" {{ old('estado', $t['estado'])=='C' ? 'selected' : '' }}>Cancelada</option>
    </select><br><br>

    <label>Operario asignado: *</label><br>
    <select name="operario_id" required>
        <option value="">-- Selecciona operario --</option>
        <?php foreach($operarios as $op): ?>
            <option value="<?= $op['id'] ?>" <?= (old('operario_id', $t['operario_id']) == $op['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($op['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Fecha de realización:</label><br>
    <input type="date" name="fecha_realizacion" value="{{ old('fecha_realizacion', $t['fecha_realizacion']) }}"><br><br>

    <label>Anotaciones antes:</label><br>
    <textarea name="anotaciones_antes">{{ old('anotaciones_antes', $t['anotaciones_antes']) }}</textarea><br><br>

    <label>Anotaciones después:</label><br>
    <textarea name="anotaciones_despues">{{ old('anotaciones_despues', $t['anotaciones_despues']) }}</textarea><br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="{{ url('tareas') }}">Cancelar</a>

@endsection