<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Helpers\Auth;

class AuthController {

    public function loginForm() {
        $ultimo = $_COOKIE['ultimo_usuario'] ?? '';
        return view('auth.login', ['ultimo' => $ultimo]);
    }

    public function login() {
        $user = strtolower(trim($_POST['usuario'] ?? ''));
        $pass = trim($_POST['password'] ?? '');
        $remember = isset($_POST['recordarme']) && $_POST['recordarme']=='1';
        $remember_session = isset($_POST['recordar_sesion']) && $_POST['recordar_sesion']=='1';

        // Verificación de usuario en memoria
        $u = User::verifyPassword($user, $pass);

        if (!$u) {
            return view('auth.login', [
                'error' => 'Usuario o contraseña incorrectos',
                'ultimo' => $user
            ]);
        }

        Auth::login($u, $remember, $remember_session);

        miredirect('tareas'); // Redirige al inicio después del login
    }

    public function logout() {
        Auth::logout();
        miredirect('login');
    }
}