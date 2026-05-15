<?php
namespace App\Helpers;
use App\Models\User;

class Auth
{
    /*
    |----------------------------------------------------------------------
    | Inicia sesión + recordar sesión
    |----------------------------------------------------------------------
    */
    public static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Si ya hay sesión → OK
        if (!empty($_SESSION['user'])) {
            return;
        }

        // Si no hay sesión pero hay cookies remember
        if (!empty($_COOKIE['remember_user']) && !empty($_COOKIE['remember_token'])) {

            $userId = intval($_COOKIE['remember_user']);
            $token = $_COOKIE['remember_token'];

            // VALIDAR HASH DEL TOKEN
            $u = User::findByRememberToken($userId, hash('sha256', $token));

            if ($u) {
                // Restaurar sesión
                $_SESSION['user'] = [
                    'id'      => $u['id'],
                    'usuario' => $u['usuario'],
                    'nombre'  => $u['nombre'],
                    'rol'     => $u['rol']
                ];
            } else {
                // Limpiar cookies corruptas
                setcookie('remember_user', '', time() - 3600, '/');
                setcookie('remember_token', '', time() - 3600, '/');
            }
        }
    }

    /*
    |----------------------------------------------------------------------
    | LOGIN
    |----------------------------------------------------------------------
    */
    public static function login($usuarioRow, $remember = false, $remember_session = false)
    {
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'      => $usuarioRow['id'],
            'usuario' => $usuarioRow['usuario'],
            'nombre'  => $usuarioRow['nombre'],
            'rol'     => $usuarioRow['rol']
        ];

        if (!empty($_POST['recordar_usuario'])) {
            setcookie('ultimo_usuario', $usuarioRow['usuario'], time() + (365 * 24 * 3600), '/');
        } else {
            setcookie('ultimo_usuario', '', time() - 3600, '/');
        }

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            User::setRememberToken($usuarioRow['id'], hash('sha256', $token));
            setcookie('remember_user', $usuarioRow['id'], time() + (3 * 24 * 3600), '/');
            setcookie('remember_token', $token, time() + (3 * 24 * 3600), '/');
        } else {
            User::clearRememberToken($usuarioRow['id']);
            setcookie('remember_user', '', time() - 3600, '/');
            setcookie('remember_token', '', time() - 3600, '/');
        }

        if ($remember_session) {
            $sid = session_id();
            setcookie(session_name(), $sid, time() + (3 * 24 * 3600), '/');
        }
    }

    /*
    |----------------------------------------------------------------------
    | LOGOUT
    |----------------------------------------------------------------------
    */
    public static function logout()
    {
        if (!empty($_SESSION['user']['id'])) {
            User::clearRememberToken($_SESSION['user']['id']);
        }

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_destroy();
        setcookie('remember_user', '', time() - 3600, '/');
        setcookie('remember_token', '', time() - 3600, '/');
    }

    /*
    |----------------------------------------------------------------------
    | Consultas de sesión
    |----------------------------------------------------------------------
    */
    public static function check()
    {
        return !empty($_SESSION['user']);
    }

    public static function user()
    {
        return $_SESSION['user'] ?? null;
    }

    /*
    |----------------------------------------------------------------------
    | Reglas de acceso
    |----------------------------------------------------------------------
    */
    public static function requireLogin()
    {
        if (!self::check()) {
            header('Location: ' . miurl('login'));
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();

        if (self::user()['rol'] !== $role) {
            header('HTTP/1.1 403 Forbidden');
            echo "Acceso denegado";
            exit;
        }
    }

    public static function requireAnyRole(array $roles)
    {
        self::requireLogin();

        if (!in_array(self::user()['rol'], $roles)) {
            header('HTTP/1.1 403 Forbidden');
            echo "Acceso denegado";
            exit;
        }
    }

    /*
    |----------------------------------------------------------------------
    | Solo administradores
    |----------------------------------------------------------------------
    */
    public static function requireAdmin()
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            header('HTTP/1.1 403 Forbidden');
            echo "Acceso denegado. Solo administradores.";
            exit;
        }
    }

    /*
    |----------------------------------------------------------------------
    | Helper rápido
    |----------------------------------------------------------------------
    */
    public static function isAdmin()
    {
        return self::check() && self::user()['rol'] === 'A';
    }
}