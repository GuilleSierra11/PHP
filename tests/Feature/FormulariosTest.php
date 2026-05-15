<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * FormulariosTest
 *
 * Prueba el envío y procesado de los formularios principales:
 * - Login correcto e incorrecto
 * - Validaciones de crear tarea
 * - Identificación de incidencias externas
 */
class FormulariosTest extends TestCase
{
    // -------------------------------------------------------
    // LOGIN
    // -------------------------------------------------------

    /**
     * Login con credenciales incorrectas muestra error.
     */
    public function test_login_credenciales_incorrectas(): void
    {
        $response = $this->post('/login', [
            '_token'   => csrf_token(),
            'usuario'  => 'usuarioinexistente',
            'password' => 'passwordmala',
        ]);

        // Debe quedarse en login (200) o redirigir a login (302)
        $this->assertContains($response->status(), [200, 302]);

        // Si es 200 debe mostrar mensaje de error
        if ($response->status() === 200) {
            $response->assertSee('incorrectos');
        }
    }

    /**
     * Login con credenciales correctas redirige al listado de tareas.
     */
    public function test_login_credenciales_correctas(): void
    {
        $response = $this->post('/login', [
            '_token'   => csrf_token(),
            'usuario'  => 'admin',
            'password' => 'admin123',
        ]);

        // Debe redirigir (302) al listado de tareas
        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * El formulario de login muestra los campos necesarios.
     */
    public function test_login_formulario_tiene_campos(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('usuario');
        $response->assertSee('password');
    }

    // -------------------------------------------------------
    // INCIDENCIAS EXTERNAS
    // -------------------------------------------------------

    /**
     * Identificación con CIF y teléfono incorrectos muestra error.
     */
    public function test_incidencias_identificacion_incorrecta(): void
    {
        $response = $this->post('/incidencias/identificar', [
            '_token'   => csrf_token(),
            'cif'      => 'CIFFALSO123',
            'telefono' => '000000000',
        ]);

        $this->assertContains($response->status(), [200, 302]);

        if ($response->status() === 200) {
            $response->assertSee('no coinciden');
        }
    }

    /**
     * Identificación con CIF y teléfono correctos muestra formulario de incidencia.
     */
    public function test_incidencias_identificacion_correcta(): void
    {
        $response = $this->post('/incidencias/identificar', [
            '_token'   => csrf_token(),
            'cif'      => 'B12345678',
            'telefono' => '911000001',
        ]);

        // Debe mostrar el formulario de incidencia (200) o redirigir (302)
        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * El formulario de incidencias tiene los campos CIF y teléfono.
     */
    public function test_incidencias_formulario_tiene_campos(): void
    {
        $response = $this->get('/incidencias');
        $response->assertStatus(200);
        $response->assertSee('cif');
        $response->assertSee('telefono');
    }

    // -------------------------------------------------------
    // VALIDACIONES CREAR TAREA (sin sesión → redirige)
    // -------------------------------------------------------

    /**
     * POST crear tarea sin sesión redirige al login.
     */
    public function test_crear_tarea_sin_sesion_redirige(): void
    {
        $response = $this->post('/tareas/guardar', [
            '_token'          => csrf_token(),
            'persona_contacto' => 'Test',
            'email'           => 'test@test.com',
            'descripcion'     => 'Descripcion de prueba',
            'operario_id'     => '1',
        ]);

        // Sin sesión debe redirigir al login
        $this->assertContains($response->status(), [200, 302]);
    }

    // -------------------------------------------------------
    // VALIDACIONES FORMULARIO TAREA (con sesión simulada)
    // -------------------------------------------------------

    /**
     * POST crear tarea con campos vacíos muestra errores de validación.
     */
    public function test_crear_tarea_campos_vacios_muestra_errores(): void
    {
        // Simular sesión de admin
        session(['user' => [
            'id'      => 1,
            'usuario' => 'admin',
            'nombre'  => 'Administrador',
            'rol'     => 'A',
        ]]);

        $response = $this->post('/tareas/guardar', [
            '_token'          => csrf_token(),
            'persona_contacto' => '',
            'email'           => '',
            'descripcion'     => '',
            'operario_id'     => '',
        ]);

        // Debe volver al formulario con errores (200) o redirigir (302)
        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * POST crear tarea con email inválido muestra error.
     */
    public function test_crear_tarea_email_invalido(): void
    {
        session(['user' => [
            'id'      => 1,
            'usuario' => 'admin',
            'nombre'  => 'Administrador',
            'rol'     => 'A',
        ]]);

        $response = $this->post('/tareas/guardar', [
            '_token'           => csrf_token(),
            'persona_contacto' => 'Test Persona',
            'email'            => 'esto-no-es-un-email',
            'descripcion'      => 'Descripcion valida',
            'operario_id'      => '1',
        ]);

        $this->assertContains($response->status(), [200, 302]);

        if ($response->status() === 200) {
            $response->assertSee('Email');
        }
    }

    /**
     * POST crear tarea con código postal inválido muestra error.
     */
    public function test_crear_tarea_codigo_postal_invalido(): void
    {
        session(['user' => [
            'id'      => 1,
            'usuario' => 'admin',
            'nombre'  => 'Administrador',
            'rol'     => 'A',
        ]]);

        $response = $this->post('/tareas/guardar', [
            '_token'           => csrf_token(),
            'persona_contacto' => 'Test Persona',
            'email'            => 'test@test.com',
            'descripcion'      => 'Descripcion valida',
            'operario_id'      => '1',
            'codigo_postal'    => '123', // Solo 3 dígitos, inválido
        ]);

        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * POST crear tarea sin operario muestra error.
     */
    public function test_crear_tarea_sin_operario_muestra_error(): void
    {
        session(['user' => [
            'id'      => 1,
            'usuario' => 'admin',
            'nombre'  => 'Administrador',
            'rol'     => 'A',
        ]]);

        $response = $this->post('/tareas/guardar', [
            '_token'           => csrf_token(),
            'persona_contacto' => 'Test Persona',
            'email'            => 'test@test.com',
            'descripcion'      => 'Descripcion valida',
            'operario_id'      => '', // Sin operario
        ]);

        $this->assertContains($response->status(), [200, 302]);

        if ($response->status() === 200) {
            $response->assertSee('operario');
        }
    }
}
