<?php
namespace App\Http\Controllers\Api;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: 'API Nosecaen S.L.',
    version: '1.0.0',
    description: 'API REST para la gestion de clientes de Nosecaen S.L.',
    contact: new OA\Contact(email: 'admin@nosecaen.com')
)]
#[OA\Server(
    url: 'http://localhost/proyectophp/proyecto/public',
    description: 'Servidor local XAMPP'
)]
#[OA\Schema(
    schema: 'Cliente',
    type: 'object',
    properties: [
        new OA\Property(property: 'id',               type: 'integer', example: 1),
        new OA\Property(property: 'cif',              type: 'string',  example: 'B12345678'),
        new OA\Property(property: 'nombre',           type: 'string',  example: 'Empresa S.L.'),
        new OA\Property(property: 'telefono',         type: 'string',  example: '900000000'),
        new OA\Property(property: 'correo',           type: 'string',  example: 'empresa@email.com'),
        new OA\Property(property: 'cuenta_corriente', type: 'string',  example: 'ES9121000418450200051332'),
        new OA\Property(property: 'pais',             type: 'string',  example: 'Espana'),
        new OA\Property(property: 'moneda',           type: 'string',  example: 'EUR'),
        new OA\Property(property: 'importe_cuota',    type: 'number',  example: 150.00),
        new OA\Property(property: 'activo',           type: 'integer', example: 1),
    ]
)]
class ApiAnnotations {}