@extends('layouts.app')
@section('contenido')
<h2>Nuevo cliente</h2>

<?php if(!empty($errores)): ?>
    <div class="errores"><ul>
        <?php foreach($errores as $m): ?><li><?= htmlspecialchars($m) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>

<form action="<?= miurl('clientes/guardar') ?>" method="post">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">

    <label>CIF: *</label><br>
    <input type="text" name="cif" value="<?= htmlspecialchars($old['cif'] ?? '') ?>" required><br><br>

    <label>Nombre: *</label><br>
    <input type="text" name="nombre" value="<?= htmlspecialchars($old['nombre'] ?? '') ?>" required><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono" value="<?= htmlspecialchars($old['telefono'] ?? '') ?>"><br><br>

    <label>Correo:</label><br>
    <input type="email" name="correo" value="<?= htmlspecialchars($old['correo'] ?? '') ?>"><br><br>

    <label>Cuenta corriente (IBAN):</label><br>
    <input type="text" name="cuenta_corriente" value="<?= htmlspecialchars($old['cuenta_corriente'] ?? '') ?>"><br><br>

    <label>País:</label><br>
    <input type="text" name="pais" value="<?= htmlspecialchars($old['pais'] ?? 'España') ?>"><br><br>

    <label>Moneda:</label><br>
    <input type="text" name="moneda" value="<?= htmlspecialchars($old['moneda'] ?? 'EUR') ?>" maxlength="5"><br><br>

    <label>Importe cuota mensual (€):</label><br>
    <input type="number" step="0.01" name="importe_cuota" value="<?= htmlspecialchars($old['importe_cuota'] ?? '0') ?>"><br><br>

    <button type="submit"><i class="fa fa-save"></i> Guardar</button>
    <a href="<?= miurl('clientes') ?>">Cancelar</a>
</form>
@endsection
