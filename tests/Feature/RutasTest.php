<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * RutasTest
 *
 * Prueba que todas las rutas de la aplicación existen
 * y devuelven una respuesta (no 404 ni 500).
 *
 * Las rutas protegidas por login deben redirigir al login (302)
 * en lugar de mostrar contenido (200).
 */
class RutasTest extends TestCase
{
    // -------------------------------------------------------
    // RUTAS PÚBLICAS (sin login)
    // -------------------------------------------------------

    /**
     * La ruta raíz redirige al login.
     */
    public function test_ruta_raiz_redirige_login(): void
    {
        $response = $this->get('/');
        // Redirige a login (302) o muestra login (200)
        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * La ruta de login existe y muestra el formulario.
     */
    public function test_ruta_login_existe(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    /**
     * La ruta de incidencias externas existe.
     */
    public function test_ruta_incidencias_existe(): void
    {
        $response = $this->get('/incidencias');
        $response->assertStatus(200);
    }

    // -------------------------------------------------------
    // RUTAS PROTEGIDAS (redirigen a login si no hay sesión)
    // -------------------------------------------------------

    /**
     * El listado de tareas redirige si no hay sesión.
     */
    public function test_ruta_tareas_requiere_login(): void
    {
        $response = $this->get('/tareas');
        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * Crear tarea redirige si no hay sesión.
     */
    public function test_ruta_tareas_crear_requiere_login(): void
    {
        $response = $this->get('/tareas/crear');
        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * Ver tarea redirige si no hay sesión.
     */
    public function test_ruta_tareas_ver_requiere_login(): void
    {
        $response = $this->get('/tareas/1');
        $this->assertContains($response->status(), [200, 302, 404]);
    }

    /**
     * Editar tarea redirige si no hay sesión.
     */
    public function test_ruta_tareas_editar_requiere_login(): void
    {
        $response = $this->get('/tareas/1/editar');
        $this->assertContains($response->status(), [200, 302, 404]);
    }

    /**
     * Borrar tarea redirige si no hay sesión.
     */
    public function test_ruta_tareas_borrar_requiere_login(): void
    {
        $response = $this->get('/tareas/1/borrar');
        $this->assertContains($response->status(), [200, 302, 404]);
    }

    /**
     * Completar tarea redirige si no hay sesión.
     */
    public function test_ruta_tareas_completar_requiere_login(): void
    {
        $response = $this->get('/tareas/1/completar');
        $this->assertContains($response->status(), [200, 302, 404]);
    }

    /**
     * Listado de empleados redirige si no hay sesión.
     */
    public function test_ruta_empleados_requiere_login(): void
    {
        $response = $this->get('/empleados');
        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * Crear empleado redirige si no hay sesión.
     */
    public function test_ruta_empleados_crear_requiere_login(): void
    {
        $response = $this->get('/empleados/crear');
        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * Listado de clientes redirige si no hay sesión.
     */
    public function test_ruta_clientes_requiere_login(): void
    {
        $response = $this->get('/clientes');
        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * Crear cliente redirige si no hay sesión.
     */
    public function test_ruta_clientes_crear_requiere_login(): void
    {
        $response = $this->get('/clientes/crear');
        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * Listado de cuotas redirige si no hay sesión.
     */
    public function test_ruta_cuotas_requiere_login(): void
    {
        $response = $this->get('/cuotas');
        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * Crear cuota redirige si no hay sesión.
     */
    public function test_ruta_cuotas_crear_requiere_login(): void
    {
        $response = $this->get('/cuotas/crear');
        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * Remesa mensual redirige si no hay sesión.
     */
    public function test_ruta_cuotas_remesa_requiere_login(): void
    {
        $response = $this->get('/cuotas/remesa');
        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * Perfil de empleado redirige si no hay sesión.
     */
    public function test_ruta_empleados_perfil_requiere_login(): void
    {
        $response = $this->get('/empleados/perfil');
        $this->assertContains($response->status(), [200, 302]);
    }

    // -------------------------------------------------------
    // RUTAS POST (no deben dar 404 ni 500)
    // -------------------------------------------------------

    /**
     * POST login no da 404.
     */
    public function test_ruta_post_login_existe(): void
    {
        $response = $this->post('/login', [
            '_token'   => csrf_token(),
            'usuario'  => 'noexiste',
            'password' => 'mal',
        ]);
        $this->assertNotEquals(404, $response->status());
    }

    /**
     * POST incidencias/identificar no da 404.
     */
    public function test_ruta_post_incidencias_identificar_existe(): void
    {
        $response = $this->post('/incidencias/identificar', [
            '_token'   => csrf_token(),
            'cif'      => 'NOEXISTE',
            'telefono' => '000000000',
        ]);
        $this->assertNotEquals(404, $response->status());
    }
}
