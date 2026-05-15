@extends('layouts.app')

@section('contenido')

<h2>Crear nueva tarea</h2>

<?php if(!empty($errores)): ?>
    <div class="errores">
        <ul>
            <?php foreach($errores as $campo => $mensaje): ?>
                <li><?= htmlspecialchars($mensaje) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= miurl('tareas/guardar') ?>" method="post">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">

    {{-- CLIENTE --}}
    <label>Cliente: <span class="obligatorio">*</span></label><br>
    <select name="cliente_id" required>
        <option value="">-- Selecciona cliente --</option>
        <?php foreach($clientes as $c): ?>
            <option value="<?= $c['id'] ?>" <?= (($old['cliente_id'] ?? '') == $c['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['nombre']) ?> (<?= htmlspecialchars($c['cif']) ?>)
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>NIF:</label><br>
    <input type="text" name="nif" value="<?= htmlspecialchars($old['nif'] ?? '') ?>"><br><br>

    <label>Persona de contacto: <span class="obligatorio">*</span></label><br>
    <input type="text" name="persona_contacto" value="<?= htmlspecialchars($old['persona_contacto'] ?? '') ?>" required><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono" value="<?= htmlspecialchars($old['telefono'] ?? '') ?>"><br><br>

    <label>Email: <span class="obligatorio">*</span></label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required><br><br>

    <label>Descripción: <span class="obligatorio">*</span></label><br>
    <textarea name="descripcion" required><?= htmlspecialchars($old['descripcion'] ?? '') ?></textarea><br><br>

    <label>Dirección:</label><br>
    <input type="text" name="direccion" value="<?= htmlspecialchars($old['direccion'] ?? '') ?>"><br><br>

    <label>Población:</label><br>
    <input type="text" name="poblacion" value="<?= htmlspecialchars($old['poblacion'] ?? '') ?>"><br><br>

    <label>Código postal:</label><br>
    <input type="text" name="codigo_postal" maxlength="5" value="<?= htmlspecialchars($old['codigo_postal'] ?? '') ?>"><br><br>

    <label>Provincia:</label><br>
    <select name="provincia">
        <option value="">-- Selecciona --</option>
        <?php foreach($provincias as $prov): ?>
            <option value="<?= $prov['id'] ?>" <?= (($old['provincia'] ?? '') == $prov['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($prov['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Estado:</label><br>
    <select name="estado">
        <?php $estados = ['P' => 'Pendiente', 'R' => 'Realizada', 'B' => 'Esperando aprobacion', 'C' => 'Cancelada']; ?>
        <?php foreach($estados as $key => $label): ?>
            <option value="<?= $key ?>" <?= (($old['estado'] ?? 'P') === $key) ? 'selected' : '' ?>>
                <?= $label ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    {{-- OPERARIO: select real de operarios (obligatorio para admin) --}}
    <label>Operario asignado: <span class="obligatorio">*</span></label><br>
    <select name="operario_id" required>
        <option value="">-- Selecciona operario --</option>
        <?php foreach($operarios as $op): ?>
            <option value="<?= $op['id'] ?>" <?= (($old['operario_id'] ?? '') == $op['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($op['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Fecha de realización (d/m/aa):</label><br>
    <input type="text" name="fecha_realizacion" placeholder="ej: 25/06/26"
           value="<?= htmlspecialchars($old['fecha_realizacion'] ?? '') ?>"><br><br>

    <label>Anotaciones previas:</label><br>
    <textarea name="anotaciones_antes"><?= htmlspecialchars($old['anotaciones_antes'] ?? '') ?></textarea><br><br>

    <button type="submit"><i class="fa fa-save"></i> Guardar</button>
    <a href="<?= miurl('tareas') ?>">Cancelar</a>
</form>

@endsection