@extends('layouts.app')
@section('contenido')
<h2><i class="fa fa-exclamation-triangle"></i> Registro de incidencia</h2>
<p>Introduce tu CIF y teléfono para identificarte como cliente.</p>

<?php if(!empty($error)): ?>
    <div class="errores"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form action="<?= miurl('incidencias/identificar') ?>" method="post">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">

    <label>CIF de la empresa: *</label><br>
    <input type="text" name="cif" required><br><br>

    <label>Teléfono registrado: *</label><br>
    <input type="text" name="telefono" required><br><br>

    <button type="submit"><i class="fa fa-arrow-right"></i> Continuar</button>
</form>
@endsection
