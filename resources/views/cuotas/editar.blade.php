@extends('layouts.app')
@section('contenido')
<h2>Editar cuota</h2>

<?php if(!empty($errores)): ?>
    <div class="errores"><ul>
        <?php foreach($errores as $m): ?><li><?= htmlspecialchars($m) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>

<form action="<?= miurl("cuotas/{$cuota['id']}/actualizar") ?>" method="post">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">

    <label>Cliente: *</label><br>
    <select name="cliente_id" required>
        <?php foreach($clientes as $c): ?>
            <option value="<?= $c['id'] ?>" <?= ($cuota['cliente_id'] == $c['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Concepto: *</label><br>
    <input type="text" name="concepto" value="<?= htmlspecialchars($cuota['concepto']) ?>" required><br><br>

    <label>Fecha emisión:</label><br>
    <input type="date" name="fecha_emision" value="<?= $cuota['fecha_emision'] ?>"><br><br>

    <label>Importe (€): *</label><br>
    <input type="number" step="0.01" name="importe" value="<?= $cuota['importe'] ?>" required><br><br>

    <label>¿Pagada?</label><br>
    <select name="pagada">
        <option value="0" <?= !$cuota['pagada'] ? 'selected' : '' ?>>No</option>
        <option value="1" <?= $cuota['pagada']  ? 'selected' : '' ?>>Sí</option>
    </select><br><br>

    <label>Fecha de pago:</label><br>
    <input type="date" name="fecha_pago" value="<?= $cuota['fecha_pago'] ?? '' ?>"><br><br>

    <label>Notas:</label><br>
    <textarea name="notas"><?= htmlspecialchars($cuota['notas'] ?? '') ?></textarea><br><br>

    <button type="submit"><i class="fa fa-save"></i> Guardar</button>
    <a href="<?= miurl('cuotas') ?>">Cancelar</a>
</form>
@endsection
