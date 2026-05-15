<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class ClienteController extends Controller
{
    #[OA\Get(
        path: '/api/v1/clientes',
        summary: 'Lista todos los clientes',
        tags: ['Clientes'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de clientes obtenida correctamente',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/Cliente')
                )
            ),
            new OA\Response(response: 401, description: 'No autenticado')
        ]
    )]
    public function index(): JsonResponse
    {
        $clientes = Cliente::all();
        return response()->json($clientes, 200);
    }

    #[OA\Post(
        path: '/api/v1/clientes',
        summary: 'Crea un nuevo cliente',
        tags: ['Clientes'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['cif', 'nombre'],
                properties: [
                    new OA\Property(property: 'cif',              type: 'string', example: 'B12345678'),
                    new OA\Property(property: 'nombre',           type: 'string', example: 'Empresa S.L.'),
                    new OA\Property(property: 'telefono',         type: 'string', example: '900000000'),
                    new OA\Property(property: 'correo',           type: 'string', example: 'empresa@email.com'),
                    new OA\Property(property: 'cuenta_corriente', type: 'string', example: 'ES9121000418450200051332'),
                    new OA\Property(property: 'pais',             type: 'string', example: 'Espana'),
                    new OA\Property(property: 'moneda',           type: 'string', example: 'EUR'),
                    new OA\Property(property: 'importe_cuota',    type: 'number', example: 150.00),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Cliente creado correctamente'),
            new OA\Response(response: 422, description: 'Datos no validos')
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $errores = $this->validar($request->all());
        if ($errores) {
            return response()->json(['errores' => $errores], 422);
        }
        Cliente::insert($request->all());
        return response()->json(['mensaje' => 'Cliente creado correctamente'], 201);
    }

    #[OA\Get(
        path: '/api/v1/clientes/{id}',
        summary: 'Obtiene un cliente por ID',
        tags: ['Clientes'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Cliente encontrado',
                content: new OA\JsonContent(ref: '#/components/schemas/Cliente')
            ),
            new OA\Response(response: 404, description: 'Cliente no encontrado')
        ]
    )]
    public function show($id): JsonResponse
    {
        $c = Cliente::find($id);
        if (!$c) {
            return response()->json(['error' => 'Cliente no encontrado'], 404);
        }
        return response()->json($c, 200);
    }

    #[OA\Put(
        path: '/api/v1/clientes/{id}',
        summary: 'Actualiza un cliente',
        tags: ['Clientes'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['cif', 'nombre'],
                properties: [
                    new OA\Property(property: 'cif',           type: 'string'),
                    new OA\Property(property: 'nombre',        type: 'string'),
                    new OA\Property(property: 'telefono',      type: 'string'),
                    new OA\Property(property: 'correo',        type: 'string'),
                    new OA\Property(property: 'pais',          type: 'string'),
                    new OA\Property(property: 'moneda',        type: 'string'),
                    new OA\Property(property: 'importe_cuota', type: 'number'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Cliente actualizado correctamente'),
            new OA\Response(response: 404, description: 'Cliente no encontrado'),
            new OA\Response(response: 422, description: 'Datos no validos')
        ]
    )]
    public function update(Request $request, $id): JsonResponse
    {
        $c = Cliente::find($id);
        if (!$c) {
            return response()->json(['error' => 'Cliente no encontrado'], 404);
        }
        $errores = $this->validar($request->all());
        if ($errores) {
            return response()->json(['errores' => $errores], 422);
        }
        Cliente::update($id, $request->all());
        return response()->json(['mensaje' => 'Cliente actualizado correctamente'], 200);
    }

    #[OA\Delete(
        path: '/api/v1/clientes/{id}',
        summary: 'Da de baja un cliente',
        tags: ['Clientes'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Cliente dado de baja correctamente'),
            new OA\Response(response: 404, description: 'Cliente no encontrado')
        ]
    )]
    public function destroy($id): JsonResponse
    {
        $c = Cliente::find($id);
        if (!$c) {
            return response()->json(['error' => 'Cliente no encontrado'], 404);
        }
        Cliente::baja($id);
        return response()->json(['mensaje' => 'Cliente dado de baja correctamente'], 200);
    }

    private function validar(array $data): array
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