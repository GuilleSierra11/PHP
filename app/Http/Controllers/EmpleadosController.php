<?php
namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Helpers\Auth;

class EmpleadosController
{
    public function index()
    {
        Auth::requireAdmin();
        $empleados = Empleado::all();
        return view('empleados.listado', ['empleados' => $empleados]);
    }

    public function crear()
    {
        Auth::requireAdmin();
        return view('empleados.crear');
    }

    public function guardar()
    {
        Auth::requireAdmin();
        $errores = $this->validar($_POST);
        if ($errores) {
            return view('empleados.crear', ['errores' => $errores, 'old' => $_POST]);
        }
        Empleado::insert($_POST);
        miredirect('empleados');
    }

    public function editar($id)
    {
        Auth::requireAdmin();
        $e = Empleado::find($id);
        if (!$e) abort(404);
        return view('empleados.editar', ['e' => $e]);
    }

    public function actualizar($id)
    {
        Auth::requireAdmin();
        $errores = $this->validar($_POST, $id);
        if ($errores) {
            $e = Empleado::find($id);
            return view('empleados.editar', ['errores' => $errores, 'e' => $e, 'old' => $_POST]);
        }
        Empleado::update($id, $_POST);
        miredirect('empleados');
    }

    public function baja($id)
    {
        Auth::requireAdmin();
        $e = Empleado::find($id);
        if (!$e) abort(404);
        return view('empleados.baja', ['e' => $e]);
    }

    public function bajaConfirmada($id)
    {
        Auth::requireAdmin();
        Empleado::baja($id);
        miredirect('empleados');
    }

    public function miPerfil()
    {
        Auth::requireLogin();
        $id = Auth::user()['id'];
        // El perfil lo sacamos de empleados si existe, si no de usuarios
        $e  = Empleado::find($id);
        return view('empleados.perfil', ['e' => $e]);
    }

    public function miPerfilGuardar()
    {
        Auth::requireLogin();
        $id      = Auth::user()['id'];
        $errores = [];
        if (empty($_POST['correo']) || !filter_var($_POST['correo'], FILTER_VALIDATE_EMAIL)) {
            $errores['correo'] = 'Correo no valido';
        }
        if ($errores) {
            $e = Empleado::find($id);
            return view('empleados.perfil', ['errores' => $errores, 'e' => $e]);
        }
        Empleado::updatePropios($id, $_POST);
        miredirect('empleados/perfil');
    }

    private function validar($data, $idActual = null)
    {
        $errores = [];
        if (empty($data['dni']))     $errores['dni']     = 'El DNI es obligatorio';
        if (empty($data['usuario'])) $errores['usuario'] = 'El usuario es obligatorio';
        if (empty($data['nombre']))  $errores['nombre']  = 'El nombre es obligatorio';
        if (empty($data['correo']) || !filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) {
            $errores['correo'] = 'El correo no es valido';
        }
        if (!in_array($data['tipo'] ?? '', ['A', 'O'])) {
            $errores['tipo'] = 'El tipo debe ser Admin u Operario';
        }
        if ($idActual === null && empty($data['password'])) {
            $errores['password'] = 'La contrasena es obligatoria';
        }
        return $errores;
    }
}