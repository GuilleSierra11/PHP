<?php
/**
 * CRUD de clientes. Solo accesible por administradores.
 *
 * @author  Tu Nombre
 * @version 1.0
 * @date    2025-12-01
 */
namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Helpers\Auth;

class ClientesController
{
    /**
     * Lista todos los clientes activos.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        Auth::requireAdmin();
        $clientes = Cliente::all();
        return view('clientes.listado', ['clientes' => $clientes]);
    }

    /**
     * Formulario de alta de cliente.
     *
     * @return \Illuminate\View\View
     */
    public function crear()
    {
        Auth::requireAdmin();
        return view('clientes.crear');
    }

    /**
     * Guarda un nuevo cliente.
     *
     * @return void
     */
    public function guardar()
    {
        Auth::requireAdmin();

        $errores = $this->validar($_POST);
        if ($errores) {
            return view('clientes.crear', ['errores' => $errores, 'old' => $_POST]);
        }

        Cliente::insert($_POST);
        miredirect('clientes');
    }

    /**
     * Formulario de edición de cliente.
     *
     * @param  int $id
     * @return \Illuminate\View\View
     */
    public function editar(int $id)
    {
        Auth::requireAdmin();
        $c = Cliente::find($id);
        if (!$c) abort(404);
        return view('clientes.editar', ['c' => $c]);
    }

    /**
     * Guarda los cambios de un cliente.
     *
     * @param  int $id
     * @return void
     */
    public function actualizar(int $id)
    {
        Auth::requireAdmin();

        $errores = $this->validar($_POST, $id);
        if ($errores) {
            $c = Cliente::find($id);
            return view('clientes.editar', ['errores' => $errores, 'c' => $c, 'old' => $_POST]);
        }

        Cliente::update($id, $_POST);
        miredirect('clientes');
    }

    /**
     * Muestra la confirmación de baja.
     *
     * @param  int $id
     * @return \Illuminate\View\View
     */
    public function baja(int $id)
    {
        Auth::requireAdmin();
        $c = Cliente::find($id);
        if (!$c) abort(404);
        return view('clientes.baja', ['c' => $c]);
    }

    /**
     * Confirma la baja del cliente.
     *
     * @param  int $id
     * @return void
     */
    public function bajaConfirmada(int $id)
    {
        Auth::requireAdmin();
        Cliente::baja($id);
        miredirect('clientes');
    }

    // -------------------------------------------------------
    // VALIDACIÓN
    // -------------------------------------------------------

    /**
     * Valida el formulario de cliente.
     *
     * @param  array    $data
     * @param  int|null $idActual
     * @return array
     */
    private function validar(array $data, ?int $idActual = null): array
    {
        $errores = [];

        if (empty($data['cif']))    $errores['cif']    = 'El CIF es obligatorio';
        if (empty($data['nombre'])) $errores['nombre'] = 'El nombre es obligatorio';

        if (!empty($data['correo']) && !filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) {
            $errores['correo'] = 'El correo no tiene un formato válido';
        }

        if (!empty($data['importe_cuota']) && !is_numeric($data['importe_cuota'])) {
            $errores['importe_cuota'] = 'El importe debe ser un número';
        }

        return $errores;
    }
}
