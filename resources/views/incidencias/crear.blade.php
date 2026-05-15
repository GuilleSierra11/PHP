@extends('layouts.app')
@section('contenido')
<h2>Nueva incidencia – <?= htmlspecialchars($cliente['nombre']) ?></h2>
<p>Rellena los datos de la incidencia. Un técnico será asignado posteriormente.</p>

<?php if(!empty($errores)): ?>
    <div class="errores"><ul>
        <?php foreach($errores as $m): ?><li><?= htmlspecialchars($m) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>

<form action="<?= miurl('incidencias/guardar') ?>" method="post">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">

    <label>Persona de contacto: *</label><br>
    <input type="text" name="persona_contacto" value="<?= htmlspecialchars($old['persona_contacto'] ?? '') ?>" required><br><br>

    <label>Teléfono de contacto:</label><br>
    <input type="text" name="telefono" value="<?= htmlspecialchars($old['telefono'] ?? '') ?>"><br><br>

    <label>Correo electrónico: *</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required><br><br>

    <label>Descripción de la incidencia: *</label><br>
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

    <label>Fecha deseada de realización (d/m/aa):</label><br>
    <input type="text" name="fecha_realizacion" placeholder="ej: 25/06/26"
           value="<?= htmlspecialchars($old['fecha_realizacion'] ?? '') ?>"><br><br>

    <label>Anotaciones:</label><br>
    <textarea name="anotaciones_antes"><?= htmlspecialchars($old['anotaciones_antes'] ?? '') ?></textarea><br><br>

    <button type="submit"><i class="fa fa-paper-plane"></i> Enviar incidencia</button>
</form>
@endsection
