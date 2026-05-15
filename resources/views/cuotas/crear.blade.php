@extends('layouts.app')
@section('contenido')
<h2>Nueva cuota</h2>

<?php if(!empty($errores)): ?>
    <div class="errores"><ul>
        <?php foreach($errores as $m): ?><li><?= htmlspecialchars($m) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>

<form action="<?= miurl('cuotas/guardar') ?>" method="post">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">

    <label>Cliente: *</label><br>
    <select name="cliente_id" required>
        <option value="">-- Selecciona --</option>
        <?php foreach($clientes as $c): ?>
            <option value="<?= $c['id'] ?>" <?= (($old['cliente_id'] ?? '') == $c['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Concepto: *</label><br>
    <input type="text" name="concepto" value="<?= htmlspecialchars($old['concepto'] ?? '') ?>" required><br><br>

    <label>Fecha emisión:</label><br>
    <input type="date" name="fecha_emision" value="<?= $old['fecha_emision'] ?? date('Y-m-d') ?>"><br><br>

    <label>Importe (€): *</label><br>
    <input type="number" step="0.01" name="importe" value="<?= htmlspecialchars($old['importe'] ?? '') ?>" required><br><br>

    <label>¿Pagada?</label><br>
    <select name="pagada">
        <option value="0">No</option>
        <option value="1" <?= (($old['pagada'] ?? 0) == 1) ? 'selected' : '' ?>>Sí</option>
    </select><br><br>

    <label>Fecha de pago:</label><br>
    <input type="date" name="fecha_pago" value="<?= $old['fecha_pago'] ?? '' ?>"><br><br>

    <label>Notas:</label><br>
    <textarea name="notas"><?= htmlspecialchars($old['notas'] ?? '') ?></textarea><br><br>

    <button type="submit"><i class="fa fa-save"></i> Guardar</button>
    <a href="<?= miurl('cuotas') ?>">Cancelar</a>
</form>
@endsection
