<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * CurrencyService
 *
 * Consulta la API pública de currency-api para obtener el tipo de cambio
 * de cualquier moneda a EUR en una fecha concreta.
 *
 * API usada: https://cdn.jsdelivr.net/npm/@fawazahmed0/currency-api@{fecha}/v1/currencies/{moneda}.json
 *
 * @author  Tu Nombre
 * @version 1.0
 * @date    2025-12-01
 */
class CurrencyService
{
    /**
     * Convierte un importe de una moneda a EUR.
     *
     * @param  float  $importe   Importe en la moneda origen
     * @param  string $moneda    Código ISO de la moneda origen (ej: USD, GBP, JPY)
     * @param  string $fecha     Fecha de conversión en formato Y-m-d (por defecto hoy)
     * @return float|null        Importe en EUR, o null si no se pudo obtener el cambio
     */
    public function convertirAEuros(float $importe, string $moneda, string $fecha = ''): ?float
    {
        // Si la moneda ya es EUR no hace falta convertir
        if (strtoupper($moneda) === 'EUR') {
            return round($importe, 2);
        }

        $fecha = $fecha ?: date('Y-m-d');

        $tasa = $this->obtenerTasaCambio($moneda, $fecha);

        if ($tasa === null) {
            return null;
        }

        return round($importe / $tasa, 2);
    }

    /**
     * Obtiene el tipo de cambio de una moneda respecto al EUR en una fecha.
     *
     * Intenta primero con la fecha exacta, si falla prueba con la fecha actual.
     *
     * @param  string $moneda   Código ISO de la moneda (ej: USD)
     * @param  string $fecha    Fecha en formato Y-m-d
     * @return float|null       Unidades de la moneda por 1 EUR, o null si falla
     */
    public function obtenerTasaCambio(string $moneda, string $fecha): ?float
    {
        $moneda = strtolower(trim($moneda));

        // Intentar con la fecha concreta
        $tasa = $this->consultarApi($moneda, $fecha);

        // Si falla, intentar con hoy (la API puede no tener datos del pasado reciente)
        if ($tasa === null) {
            $tasa = $this->consultarApi($moneda, 'latest');
        }

        return $tasa;
    }

    /**
     * Consulta la API currency-api y extrae la tasa EUR -> moneda.
     * Para convertir a EUR dividimos el importe entre esta tasa.
     *
     * @param  string $moneda  Código ISO en minúsculas
     * @param  string $fecha   Fecha Y-m-d o 'latest'
     * @return float|null
     */
    private function consultarApi(string $moneda, string $fecha): ?float
    {
        // La API devuelve: cuántas unidades de cada moneda equivalen a 1 EUR
        $url = "https://cdn.jsdelivr.net/npm/@fawazahmed0/currency-api@{$fecha}/v1/currencies/eur.json";

        try {
            $response = Http::timeout(10)->get($url);

            if (!$response->successful()) {
                return null;
            }

            $data = $response->json();

            // La respuesta tiene la forma: { "date": "...", "eur": { "usd": 1.08, "gbp": 0.85, ... } }
            if (!isset($data['eur'][$moneda])) {
                return null;
            }

            return (float) $data['eur'][$moneda];

        } catch (\Exception $e) {
            // Si la API falla devolvemos null
            return null;
        }
    }
}
