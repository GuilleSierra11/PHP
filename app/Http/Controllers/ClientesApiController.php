<?php
namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Helpers\Auth;
use Illuminate\Http\Request;

class ClientesApiController extends Controller
{
    /**
     * Devuelve todos los clientes en JSON.
     */
    public function index()
    {
        Auth::requireAdmin();
        $clientes = Cliente::all();
        return response()->json($clientes);
    }

    /**
     * Devuelve un cliente en JSON.
     */
    public function show($id)
    {
        Auth::requireAdmin();
        $c = Cliente::find($id);
        if (!$c) return response()->json(['error' => 'No encontrado'], 404);
        return response()->json($c);
    }

    /**
     * Crea un nuevo cliente.
     */
    public function store(Request $request)
    {
        Auth::requireAdmin();

        $errores = $this->validar($request->all());
        if ($errores) {
            return response()->json(['errores' => $errores], 422);
        }

        Cliente::insert($request->all());
        return response()->json(['ok' => true, 'mensaje' => 'Cliente creado correctamente']);
    }

    /**
     * Actualiza un cliente.
     */
    public function update(Request $request, $id)
    {
        Auth::requireAdmin();

        $errores = $this->validar($request->all());
        if ($errores) {
            return response()->json(['errores' => $errores], 422);
        }

        Cliente::update($id, $request->all());
        return response()->json(['ok' => true, 'mensaje' => 'Cliente actualizado correctamente']);
    }

    /**
     * Da de baja un cliente.
     */
    public function destroy($id)
    {
        Auth::requireAdmin();
        Cliente::baja($id);
        return response()->json(['ok' => true, 'mensaje' => 'Cliente dado de baja correctamente']);
    }

    private function validar($data)
    {
        $errores = [];
        if (empty($data['cif']))    $errores['cif']    = 'El CIF es obligatorio';
        if (empty($data['nombre'])) $errores['nombre'] = 'El nombre es obligatorio';
        if (!empty($data['correo']) && !filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) {
            $errores['correo'] = 'El correo no tiene formato valido';
        }
        if (!empty($data['importe_cuota']) && !is_numeric($data['importe_cuota'])) {
            $errores['importe_cuota'] = 'El importe debe ser un numero';
        }
        return $errores;
    }
}
