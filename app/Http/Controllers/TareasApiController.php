<?php
namespace App\Http\Controllers;

use App\Models\Tarea;
use App\Models\Empleado;
use App\Models\Cliente;
use App\Models\Provincias;
use App\Helpers\Auth;
use App\Models\BD;
use PDO;

class TareasApiController extends Controller
{
    public function index()
    {
        Auth::requireLogin();
        if (Auth::isAdmin()) {
            $tareas = Tarea::all();
        } else {
            $tareas = Tarea::porOperario(Auth::user()['id']);
        }
        return response()->json($tareas);
    }

    public function show($id)
    {
        Auth::requireLogin();
        $t = Tarea::find($id);
        if (!$t) return response()->json(['error' => 'No encontrada'], 404);
        return response()->json($t);
    }

    public function store()
    {
        Auth::requireAdmin();
        $data = request()->all();

        $errores = $this->validar($data);
        if ($errores) {
            return response()->json(['errores' => $errores], 422);
        }

        $data['origen'] = 'admin';
        $data['nif']    = $data['nif'] ?? '';
        Tarea::insert($data);
        return response()->json(['ok' => true, 'mensaje' => 'Tarea creada correctamente']);
    }

    public function update($id)
    {
        Auth::requireAdmin();
        $data = request()->all();

        $errores = $this->validar($data);
        if ($errores) {
            return response()->json(['errores' => $errores], 422);
        }

        $db   = BD::getConexion();
        $stmt = $db->prepare(
            "UPDATE tareas SET cliente_id=?, nif=?, persona_contacto=?, telefono=?, email=?,
             descripcion=?, direccion=?, poblacion=?, codigo_postal=?, provincia=?,
             estado=?, operario_id=?, fecha_realizacion=?, anotaciones_antes=?
             WHERE id=?"
        );
        $stmt->execute([
            !empty($data['cliente_id'])  ? $data['cliente_id']  : null,
            $data['nif']                 ?? '',
            $data['persona_contacto'],
            $data['telefono']            ?? null,
            $data['email'],
            $data['descripcion'],
            $data['direccion']           ?? null,
            $data['poblacion']           ?? null,
            $data['codigo_postal']       ?? null,
            $data['provincia']           ?? null,
            $data['estado']              ?? 'P',
            !empty($data['operario_id']) ? $data['operario_id'] : null,
            $data['fecha_realizacion']   ?? null,
            $data['anotaciones_antes']   ?? null,
            $id
        ]);

        return response()->json(['ok' => true, 'mensaje' => 'Tarea actualizada correctamente']);
    }

    public function destroy($id)
    {
        Auth::requireAdmin();
        Tarea::delete($id);
        return response()->json(['ok' => true, 'mensaje' => 'Tarea eliminada correctamente']);
    }

    public function opciones()
    {
        Auth::requireLogin();
        return response()->json([
            'operarios'  => Empleado::operarios(),
            'clientes'   => Cliente::all(),
            'provincias' => Provincias::all(),
        ]);
    }

    private function validar($data)
    {
        $errores = [];
        if (empty($data['persona_contacto'])) {
            $errores['persona_contacto'] = 'La persona de contacto es obligatoria';
        }
        if (empty($data['descripcion'])) {
            $errores['descripcion'] = 'La descripcion es obligatoria';
        }
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errores['email'] = 'El email es obligatorio y debe ser valido';
        }
        if (!empty($data['codigo_postal']) && !preg_match('/^\d{5}$/', $data['codigo_postal'])) {
            $errores['codigo_postal'] = 'El CP debe tener 5 digitos';
        }
        if (!empty($data['telefono']) && !preg_match('/^[\d\s\-\+\(\)]+$/', $data['telefono'])) {
            $errores['telefono'] = 'Telefono con formato invalido';
        }
        if (empty($data['operario_id'])) {
            $errores['operario_id'] = 'Debes asignar un operario';
        }
        return $errores;
    }
}
