<?php
namespace App\Http\Controllers;

use App\Models\Cuota;
use App\Helpers\Auth;

class CuotasApiController extends Controller
{
    public function index()
    {
        Auth::requireAdmin();
        return response()->json(Cuota::all());
    }

    public function store()
    {
        Auth::requireAdmin();
        $data    = request()->all();
        $errores = $this->validar($data);
        if ($errores) {
            return response()->json(['errores' => $errores], 422);
        }
        Cuota::insert($data);
        return response()->json(['ok' => true, 'mensaje' => 'Cuota creada correctamente']);
    }

    public function update($id)
    {
        Auth::requireAdmin();
        $data    = request()->all();
        $errores = $this->validar($data);
        if ($errores) {
            return response()->json(['errores' => $errores], 422);
        }
        Cuota::update($id, $data);
        return response()->json(['ok' => true, 'mensaje' => 'Cuota actualizada correctamente']);
    }

    public function destroy($id)
    {
        Auth::requireAdmin();
        Cuota::delete($id);
        return response()->json(['ok' => true, 'mensaje' => 'Cuota eliminada correctamente']);
    }

    private function validar($data)
    {
        $errores = [];
        if (empty($data['cliente_id'])) $errores['cliente_id'] = 'Selecciona un cliente';
        if (empty($data['concepto']))   $errores['concepto']   = 'El concepto es obligatorio';
        if (!isset($data['importe']) || !is_numeric($data['importe'])) {
            $errores['importe'] = 'El importe debe ser un numero';
        }
        return $errores;
    }
}
