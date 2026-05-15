<?php
namespace App\Http\Controllers;

use App\Models\Tarea;
use App\Models\User;
use App\Models\Empleado;
use App\Models\BD;
use App\Models\Cliente;
use App\Helpers\Auth;
use PDO;

class TareasController {

    public function index() {
        Auth::requireLogin();

        if (Auth::isAdmin()) {
            $tareas = Tarea::all();
        } else {
            $tareas = Tarea::porOperario(Auth::user()['id']);
        }

        return view('tareas.listado', ['tareas' => $tareas]);
    }

    public function crear() {
        Auth::requireAdmin();
        $operarios  = Empleado::operarios();
        $clientes   = Cliente::all();
        $provincias = \App\Models\Provincias::all();
        return view('tareas.crear', compact('operarios', 'clientes', 'provincias'));
    }

    public function guardar() {
        Auth::requireAdmin();

        $errores = [];

        if (empty($_POST['persona_contacto'])) {
            $errores['persona_contacto'] = "El nombre es obligatorio";
        }

        if (empty($_POST['descripcion'])) {
            $errores['descripcion'] = "La descripcion es obligatoria";
        }

        if (!filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
            $errores['email'] = "Email invalido";
        }

        if (!empty($_POST['codigo_postal']) && !preg_match('/^\d{5}$/', $_POST['codigo_postal'])) {
            $errores['codigo_postal'] = "El CP debe tener 5 numeros";
        }

        if (!empty($_POST['telefono']) && !preg_match('/^[\d\s\-\+\(\)]+$/', $_POST['telefono'])) {
            $errores['telefono'] = "Telefono con formato invalido";
        }

        if (empty($_POST['operario_id'])) {
            $errores['operario_id'] = "Debes asignar un operario";
        }

        if ($errores) {
            $operarios  = Empleado::operarios();
            $clientes   = Cliente::all();
            $provincias = \App\Models\Provincias::all();
            return view('tareas.crear', [
                'errores'    => $errores,
                'old'        => $_POST,
                'operarios'  => $operarios,
                'clientes'   => $clientes,
                'provincias' => $provincias,
            ]);
        }

        $_POST['origen'] = 'admin';
        $_POST['nif']    = $_POST['nif'] ?? '';

        try {
            Tarea::insert($_POST);
        } catch (\Exception $e) {
            dd($e->getMessage());
        }

        miredirect('tareas');
    }

    public function ver($id) {
        Auth::requireLogin();

        $db = BD::getConexion();

        $stmt = $db->prepare("SELECT * FROM tareas WHERE id = ?");
        $stmt->execute([$id]);
        $t = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$t) {
            abort(404, "Tarea no encontrada");
        }

        if (Auth::isAdmin() === false && $t['operario_id'] != Auth::user()['id']) {
            http_response_code(403);
            echo "Acceso denegado.";
            exit;
        }

        $provincia = '';
        if (!empty($t['provincia'])) {
            $stmtProv = $db->prepare("SELECT nombre FROM provincias WHERE id = ?");
            $stmtProv->execute([$t['provincia']]);
            $prov = $stmtProv->fetch(PDO::FETCH_ASSOC);
            $provincia = $prov ? $prov['nombre'] : '';
        }

        $fotos = [];
        if (!empty($t['fotos'])) {
            $fotos = json_decode($t['fotos'], true);
            if (!is_array($fotos)) $fotos = [];
        }

        return view('tareas.ver', [
            't'         => $t,
            'provincia' => $provincia,
            'fotos'     => $fotos
        ]);
    }

    public function editar($id) {
        Auth::requireAdmin();

        $t          = Tarea::find($id);
        $provincias = \App\Models\Provincias::all();
        $operarios  = Empleado::operarios();
        $clientes   = Cliente::all();

        return view('tareas.editar', compact('t', 'provincias', 'operarios', 'clientes'));
    }

    public function actualizar($id) {
        Auth::requireAdmin();

        $db = BD::getConexion();
        $sql = "UPDATE tareas SET 
                    cliente_id = ?, nif = ?, persona_contacto = ?, telefono = ?, email = ?,
                    descripcion = ?, direccion = ?, poblacion = ?, codigo_postal = ?,
                    provincia = ?, estado = ?, operario_id = ?,
                    fecha_realizacion = ?, anotaciones_antes = ?, anotaciones_despues = ? 
                WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $_POST['cliente_id']          ?? null,
            $_POST['nif']                 ?? '',
            $_POST['persona_contacto']    ?? '',
            $_POST['telefono']            ?? '',
            $_POST['email']               ?? '',
            $_POST['descripcion']         ?? '',
            $_POST['direccion']           ?? '',
            $_POST['poblacion']           ?? '',
            $_POST['codigo_postal']       ?? '',
            $_POST['provincia']           ?? '',
            $_POST['estado']              ?? '',
            $_POST['operario_id']         ?? null,
            $_POST['fecha_realizacion']   ?? '',
            $_POST['anotaciones_antes']   ?? '',
            $_POST['anotaciones_despues'] ?? '',
            $id
        ]);

        miredirect('tareas');
    }

    public function borrar($id) {
        Auth::requireAdmin();
        $t = Tarea::find($id);
        return view('tareas.borrar', ['t' => $t]);
    }

    public function borrarConfirmado($id) {
        Auth::requireAdmin();

        $db = BD::getConexion();
        $stmt = $db->prepare("DELETE FROM tareas WHERE id = ?");
        $stmt->execute([$id]);

        miredirect('tareas');
    }

    public function completar($id) {
        Auth::requireLogin();
        $t = Tarea::find($id);
        return view('tareas.completar', ['t' => $t]);
    }

    public function completarGuardar($id)
    {
        Auth::requireLogin();

        $db    = BD::getConexion();
        $tarea = Tarea::find($id);

        $dirResumen = base_path('storage/adjuntos/resumenes/');
        $dirFotos   = base_path('storage/adjuntos/fotos/');

        if (!is_dir($dirResumen)) mkdir($dirResumen, 0777, true);
        if (!is_dir($dirFotos))   mkdir($dirFotos,   0777, true);

        if (!empty($_FILES['fichero_resumen']['name'])) {
            $tmp  = $_FILES['fichero_resumen']['tmp_name'];
            $ext  = pathinfo($_FILES['fichero_resumen']['name'], PATHINFO_EXTENSION);
            $name = 'resumen_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            if (!move_uploaded_file($tmp, $dirResumen . $name)) {
                die("ERROR MOVIENDO RESUMEN A: " . $dirResumen . $name);
            }
            $tarea['fichero_resumen'] = $name;
        }

        $fotosExistentes = !empty($tarea['fotos']) ? json_decode($tarea['fotos'], true) : [];

        if (!empty($_FILES['fotos']['name'][0])) {
            foreach ($_FILES['fotos']['name'] as $i => $original) {
                $tmp  = $_FILES['fotos']['tmp_name'][$i];
                $ext  = pathinfo($original, PATHINFO_EXTENSION);
                $name = 'foto_' . time() . '_' . $i . '_' . rand(1000, 9999) . '.' . $ext;
                if (!move_uploaded_file($tmp, $dirFotos . $name)) {
                    die("ERROR MOVIENDO FOTO A: " . $dirFotos . $name);
                }
                $fotosExistentes[] = $name;
            }
        }

        $sql  = "UPDATE tareas SET estado=?, fecha_realizacion=?, anotaciones_despues=?, fichero_resumen=?, fotos=? WHERE id=?";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $_POST['estado']               ?? $tarea['estado'],
            $_POST['fecha_realizacion']    ?? $tarea['fecha_realizacion'],
            $_POST['anotaciones_despues']  ?? $tarea['anotaciones_despues'],
            $tarea['fichero_resumen']      ?? '',
            json_encode($fotosExistentes),
            $id
        ]);

        miredirect('tareas');
    }

    public function descargarResumen($id)
    {
        $tarea = Tarea::find($id);

        if (!$tarea || empty($tarea['fichero_resumen'])) {
            return miredirect("tareas/{$id}");
        }

        $rutaFichero = base_path('storage/adjuntos/resumenes/') . $tarea['fichero_resumen'];

        if (!file_exists($rutaFichero)) {
            return miredirect("tareas/{$id}");
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($rutaFichero) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($rutaFichero));
        readfile($rutaFichero);
        exit();
    }

    public function descargarFoto($id, $index)
    {
        $tarea = Tarea::find($id);

        if (!$tarea || empty($tarea['fotos'])) {
            miredirect("tareas/{$id}");
        }

        $fotos = json_decode($tarea['fotos'], true);
        if (!isset($fotos[$index])) {
            miredirect("tareas/{$id}");
        }

        $ruta = base_path('storage/adjuntos/fotos/') . $fotos[$index];
        if (!file_exists($ruta)) {
            miredirect("tareas/{$id}");
        }

        header('Content-Type: image/jpeg');
        header('Content-Disposition: attachment; filename="' . basename($ruta) . '"');
        header('Content-Length: ' . filesize($ruta));
        readfile($ruta);
        exit;
    }

    public function incidenciaForm()
    {
        return view('incidencias.identificacion');
    }

    public function incidenciaIdentificar()
    {
        $cif      = trim($_POST['cif']      ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        $cliente = Cliente::findByCifTelefono($cif, $telefono);

        if (!$cliente) {
            return view('incidencias.identificacion', [
                'error' => 'CIF o telefono no coinciden con ningun cliente registrado.',
            ]);
        }

        $_SESSION['cliente_incidencia'] = $cliente;

        $provincias = \App\Models\Provincias::all();
        return view('incidencias.crear', [
            'cliente'    => $cliente,
            'provincias' => $provincias,
        ]);
    }

    public function incidenciaGuardar()
    {
        if (empty($_SESSION['cliente_incidencia'])) {
            miredirect('incidencias');
        }

        $cliente = $_SESSION['cliente_incidencia'];

        $errores = [];
        if (empty($_POST['persona_contacto'])) $errores['persona_contacto'] = 'Obligatorio';
        if (empty($_POST['descripcion']))      $errores['descripcion']      = 'Obligatorio';
        if (!filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) $errores['email'] = 'Email invalido';

        if ($errores) {
            $provincias = \App\Models\Provincias::all();
            return view('incidencias.crear', [
                'errores'    => $errores,
                'old'        => $_POST,
                'cliente'    => $cliente,
                'provincias' => $provincias,
            ]);
        }

        $_POST['cliente_id']  = $cliente['id'];
        $_POST['operario_id'] = null;
        $_POST['estado']      = 'P';
        $_POST['origen']      = 'cliente';
        $_POST['nif']         = '';

        Tarea::insert($_POST);

        unset($_SESSION['cliente_incidencia']);

        return view('incidencias.ok');
    }
}