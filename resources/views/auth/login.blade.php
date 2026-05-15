@extends('layouts.app')

@section('contenido')

<h2>Iniciar sesión</h2>

@if(!empty($error))
<div class="error">{{ $error }}</div>
@endif

<form method="POST" action="{{ miurl('login') }}">
    @csrf
    <label>Usuario</label><br>
    <input type="text" name="usuario" value="{{ old('usuario', $ultimo ?? '') }}"><br><br>
    <label>Contraseña</label><br>
    <input type="password" name="password"><br><br>

    <small style="color:#888; font-size:12px; display:block; margin-top:4px;">
        Usuarios de prueba:<br>
        <strong>admin</strong> → admin123<br>
        <strong>operario</strong> → operario123
    </small><br>

    <label>
        <input type="checkbox" name="recordarme" value="1"> Recordarme 3 días
    </label><br>
    <label>
        <input type="checkbox" name="recordar_sesion" value="1"> Mantener sesión 3 días
    </label><br>
    <label>
        <input type="checkbox" name="recordar_usuario" value="1"> Guardar nombre de usuario
    </label><br><br>

    <button type="submit">Entrar</button>
</form>

<br>
<hr>
<p style="text-align:center; color:#666; margin:15px 0">O inicia sesión con</p>

<div style="display:flex; gap:10px; justify-content:center;">
    <a href="<?= miurl('auth/google') ?>"
       style="display:flex; align-items:center; gap:8px; padding:10px 20px;
              background:white; border:1px solid #ddd; border-radius:4px;
              text-decoration:none; color:#333; font-weight:bold;">
        <img src="https://www.google.com/favicon.ico" width="20" height="20">
        Google
    </a>

    <a href="<?= miurl('auth/facebook') ?>"
       style="display:flex; align-items:center; gap:8px; padding:10px 20px;
              background:#1877f2; border:1px solid #1877f2; border-radius:4px;
              text-decoration:none; color:white; font-weight:bold;">
        <i class="fa fa-facebook"></i>
        Facebook
    </a>
</div>

@endsection