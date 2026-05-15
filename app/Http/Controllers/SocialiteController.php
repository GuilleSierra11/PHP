<?php
namespace App\Http\Controllers;

use App\Helpers\Auth;
use App\Models\BD;
use Laravel\Socialite\Facades\Socialite;
use PDO;

class SocialiteController extends Controller
{
    public function redirectGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            miredirect('login');
        }

        $this->loginOAuth('google', $googleUser->getId(), $googleUser->getName(), $googleUser->getEmail());
    }

    public function redirectFacebook()
{
    return Socialite::driver('facebook')
        ->with(['scope' => 'public_profile'])
        ->redirect();
}
    public function callbackFacebook()
{
    try {
        $fbUser = Socialite::driver('facebook')->user();
    } catch (\Exception $e) {
        miredirect('login');
    }

    $this->loginOAuth('facebook', $fbUser->getId(), $fbUser->getName(), $fbUser->getId() . '@facebook.com');
}
    private function loginOAuth(string $proveedor, string $socialId, string $nombre, string $email): void
    {
        $db = BD::getConexion();

        $stmt = $db->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            $stmt = $db->prepare("INSERT INTO usuarios (usuario, nombre, password, rol) VALUES (?, ?, ?, 'O')");
            $stmt->execute([$email, $nombre, password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT)]);

            $stmt = $db->prepare("SELECT * FROM usuarios WHERE usuario = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['user'] = [
            'id'      => $usuario['id'],
            'usuario' => $usuario['usuario'],
            'nombre'  => $usuario['nombre'],
            'rol'     => $usuario['rol'],
        ];

        miredirect('tareas');
    }
}
