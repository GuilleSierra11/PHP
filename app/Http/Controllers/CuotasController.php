<?php
namespace App\Http\Controllers;

use App\Models\Cuota;
use App\Models\Cliente;
use App\Helpers\Auth;
use App\Services\CurrencyService;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class CuotasController
{
    public function index()
    {
        Auth::requireAdmin();
        $cuotas = Cuota::all();
        return view('cuotas.listado', ['cuotas' => $cuotas]);
    }

    public function crear()
    {
        Auth::requireAdmin();
        $clientes = Cliente::all();
        return view('cuotas.crear', ['clientes' => $clientes]);
    }

    public function guardar()
    {
        Auth::requireAdmin();
        $errores = $this->validar($_POST);
        if ($errores) {
            $clientes = Cliente::all();
            return view('cuotas.crear', ['errores' => $errores, 'old' => $_POST, 'clientes' => $clientes]);
        }
        Cuota::insert($_POST);
        miredirect('cuotas');
    }

    public function editar($id)
    {
        Auth::requireAdmin();
        $cuota    = Cuota::find($id);
        $clientes = Cliente::all();
        if (!$cuota) abort(404);
        return view('cuotas.editar', ['cuota' => $cuota, 'clientes' => $clientes]);
    }

    public function actualizar($id)
    {
        Auth::requireAdmin();
        $errores = $this->validar($_POST);
        if ($errores) {
            $clientes = Cliente::all();
            $cuota    = Cuota::find($id);
            return view('cuotas.editar', ['errores' => $errores, 'cuota' => $cuota, 'clientes' => $clientes]);
        }
        Cuota::update($id, $_POST);
        miredirect('cuotas');
    }

    public function borrar($id)
    {
        Auth::requireAdmin();
        $cuota = Cuota::find($id);
        if (!$cuota) abort(404);
        return view('cuotas.borrar', ['cuota' => $cuota]);
    }

    public function borrarConfirmado($id)
    {
        Auth::requireAdmin();
        Cuota::delete($id);
        miredirect('cuotas');
    }

    /**
     * Marca una cuota como pagada.
     * Convierte automáticamente el importe a EUR usando la API de divisas
     * con el tipo de cambio del día de pago.
     */
    public function marcarPagada($id)
{
    Auth::requireAdmin();

    $fecha_pago = $_POST['fecha_pago'] ?? date('Y-m-d');
    $cuota      = Cuota::find($id);

    if (!$cuota) abort(404);

    $importe_euros = null;
    $moneda        = strtoupper($cuota['moneda'] ?? 'EUR');

    if ($moneda === 'EUR') {
        $importe_euros = (float) $cuota['importe'];
    } else {
        $currency      = new CurrencyService();
        $importe_euros = $currency->convertirAEuros(
            (float) $cuota['importe'],
            $moneda,
            $fecha_pago
        );
    }

    Cuota::marcarPagada($id, $fecha_pago, $importe_euros);
    miredirect('cuotas');
}

    public function remesa()
    {
        Auth::requireAdmin();
        return view('cuotas.remesa');
    }

    public function remesaGuardar()
    {
        Auth::requireAdmin();
        $concepto      = trim($_POST['concepto']      ?? '');
        $fecha_emision = trim($_POST['fecha_emision'] ?? date('Y-m-d'));

        if (empty($concepto)) {
            return view('cuotas.remesa', ['error' => 'El concepto es obligatorio']);
        }

        $creadas = Cuota::generarRemesa($concepto, $fecha_emision);
        miredirect('cuotas?remesa=' . $creadas);
    }

    public function facturaPdf($id)
    {
        Auth::requireAdmin();
        $cuota = Cuota::find($id);
        if (!$cuota) abort(404);

        $dir = base_path('storage/facturas/');
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $nombreFichero = 'factura_' . $id . '_' . time() . '.pdf';
        $rutaPdf       = $dir . $nombreFichero;

        $this->generarPdf($cuota, $rutaPdf);

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="factura_' . $id . '.pdf"');
        header('Content-Length: ' . filesize($rutaPdf));
        readfile($rutaPdf);
        exit;
    }

    public function facturaEnviar($id)
    {
        Auth::requireAdmin();
        $cuota = Cuota::find($id);
        if (!$cuota) abort(404);

        if (empty($cuota['correo'])) {
            miredirect('cuotas?error=sin_correo');
        }

        $dir = base_path('storage/facturas/');
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $nombreFichero = 'factura_' . $id . '_' . time() . '.pdf';
        $rutaPdf       = $dir . $nombreFichero;
        $this->generarPdf($cuota, $rutaPdf);

        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'spartakmoguer@gmail.com';
            $mail->Password   = 'uksy uyzj qaez beiw';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom('spartakmoguer@gmail.com', 'Nosecaen S.L.');
            $mail->addAddress($cuota['correo'], $cuota['cliente_nombre']);
            $mail->addAttachment($rutaPdf, 'factura_' . $id . '.pdf');

            $mail->isHTML(false);
            $mail->Subject = 'Factura cuota - ' . $cuota['concepto'];
            $mail->Body    = 'Estimado cliente ' . $cuota['cliente_nombre'] . ',' . "\r\n\r\n"
                           . 'Adjuntamos la factura: ' . $cuota['concepto'] . "\r\n"
                           . 'Importe: ' . $cuota['importe'] . ' ' . ($cuota['moneda'] ?? 'EUR') . "\r\n\r\n"
                           . 'Saludos,' . "\r\n" . 'Nosecaen S.L.';

            $mail->send();
            miredirect('cuotas?enviado=1');
        } catch (Exception $e) {
            miredirect('cuotas?error=correo');
        }
    }

    private function generarPdf($cuota, $rutaPdf)
    {
        require_once base_path('vendor/setasign/fpdf/fpdf.php');

        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'FACTURA', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 12);
        $pdf->Ln(5);

        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(0, 8, 'Nosecaen S.L. / SiempreColgados', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 6, 'CIF: A00000000 | Tel: 900 000 000', 0, 1);
        $pdf->Cell(0, 6, 'Email: spartakmoguer@gmail.com', 0, 1);
        $pdf->Ln(5);

        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(0, 8, 'Cliente:', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 6, $cuota['cliente_nombre'] ?? '', 0, 1);
        $pdf->Cell(0, 6, 'CIF: ' . ($cuota['cif'] ?? ''), 0, 1);
        $pdf->Cell(0, 6, 'Email: ' . ($cuota['correo'] ?? ''), 0, 1);
        $pdf->Ln(5);

        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetFillColor(220, 220, 220);
        $pdf->Cell(90, 8, 'Concepto', 1, 0, 'L', true);
        $pdf->Cell(40, 8, 'Fecha emision', 1, 0, 'C', true);
        $pdf->Cell(30, 8, 'Importe', 1, 0, 'R', true);
        $pdf->Cell(30, 8, 'En EUR', 1, 1, 'R', true);

        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(90, 8, $cuota['concepto'], 1, 0);
        $pdf->Cell(40, 8, $cuota['fecha_emision'], 1, 0, 'C');
        $pdf->Cell(30, 8, number_format($cuota['importe'], 2) . ' ' . ($cuota['moneda'] ?? 'EUR'), 1, 0, 'R');
        $pdf->Cell(30, 8, $cuota['importe_euros'] ? number_format($cuota['importe_euros'], 2) . ' EUR' : '-', 1, 1, 'R');

        $pdf->Ln(5);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(160, 8, 'TOTAL EUR', 0, 0, 'R');
        $pdf->Cell(30,  8, $cuota['importe_euros'] ? number_format($cuota['importe_euros'], 2) . ' EUR' : '-', 1, 1, 'R');

        if (!empty($cuota['notas'])) {
            $pdf->Ln(10);
            $pdf->SetFont('Arial', 'I', 9);
            $pdf->MultiCell(0, 6, 'Notas: ' . $cuota['notas']);
        }

        $pdf->Output('F', $rutaPdf);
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