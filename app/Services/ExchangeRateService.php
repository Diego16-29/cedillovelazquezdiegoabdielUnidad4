<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ExchangeRateService
{
    /**
     * Obtiene los tipos de cambio reales desde el Web Service externo configurado.
     *
     * @return array{
     *     success: bool,
     *     provider: string,
     *     endpoint: string,
     *     status_code: int|null,
     *     base: string,
     *     updated_at: string|null,
     *     rates_to_mxn: array<string, float>,
     *     raw_rates: array<string, float>,
     *     error: string|null
     * }
     */
    public function obtenerTiposDeCambio(bool $forzarActualizacion = false): array
    {
        $cacheKey = 'sige_exchange_rates_mxn';

        if ($forzarActualizacion) {
            Cache::forget($cacheKey);
        }

        $cached = Cache::get($cacheKey);
        if (is_array($cached) && ($cached['success'] ?? false) === true) {
            return $cached;
        }

        $primaryUrl = (string) config('services.exchange_rate.url', 'https://open.er-api.com/v6/latest/MXN');
        $fallbackUrl = (string) config('services.exchange_rate.fallback_url', 'https://api.frankfurter.dev/v1/latest');

        try {
            $response = Http::timeout(8)
                ->acceptJson()
                ->get($primaryUrl);

            if ($response->successful()) {
                $payload = $response->json();
                $rates = $payload['rates'] ?? [];

                if (! empty($rates['USD']) && ! empty($rates['EUR'])) {
                    $result = [
                        'success' => true,
                        'provider' => 'ExchangeRate-API (open.er-api.com)',
                        'endpoint' => $primaryUrl,
                        'status_code' => $response->status(),
                        'base' => $payload['base_code'] ?? 'MXN',
                        'updated_at' => $payload['time_last_update_utc'] ?? now()->toDateTimeString(),
                        'rates_to_mxn' => [
                            'USD' => round(1 / (float) $rates['USD'], 4),
                            'EUR' => round(1 / (float) $rates['EUR'], 4),
                            'CAD' => isset($rates['CAD']) && (float) $rates['CAD'] > 0 ? round(1 / (float) $rates['CAD'], 4) : 0.0,
                            'GBP' => isset($rates['GBP']) && (float) $rates['GBP'] > 0 ? round(1 / (float) $rates['GBP'], 4) : 0.0,
                        ],
                        'raw_rates' => [
                            'USD' => (float) $rates['USD'],
                            'EUR' => (float) $rates['EUR'],
                            'CAD' => (float) ($rates['CAD'] ?? 0),
                            'GBP' => (float) ($rates['GBP'] ?? 0),
                        ],
                        'error' => null,
                    ];

                    Cache::put($cacheKey, $result, now()->addMinutes(30));

                    return $result;
                }
            }
        } catch (Throwable $e) {
            Log::warning('Error consultando API primaria de tipo de cambio: '.$e->getMessage());
        }

        try {
            $fallbackEndpoint = $fallbackUrl.'?base=MXN&symbols=USD,EUR,CAD,GBP';
            $response = Http::timeout(8)
                ->acceptJson()
                ->get($fallbackEndpoint);

            if ($response->successful()) {
                $payload = $response->json();
                $rates = $payload['rates'] ?? [];

                if (! empty($rates['USD']) && ! empty($rates['EUR'])) {
                    $result = [
                        'success' => true,
                        'provider' => 'Frankfurter European Central Bank API',
                        'endpoint' => $fallbackEndpoint,
                        'status_code' => $response->status(),
                        'base' => $payload['base'] ?? 'MXN',
                        'updated_at' => $payload['date'] ?? now()->toDateString(),
                        'rates_to_mxn' => [
                            'USD' => round(1 / (float) $rates['USD'], 4),
                            'EUR' => round(1 / (float) $rates['EUR'], 4),
                            'CAD' => isset($rates['CAD']) && (float) $rates['CAD'] > 0 ? round(1 / (float) $rates['CAD'], 4) : 0.0,
                            'GBP' => isset($rates['GBP']) && (float) $rates['GBP'] > 0 ? round(1 / (float) $rates['GBP'], 4) : 0.0,
                        ],
                        'raw_rates' => [
                            'USD' => (float) $rates['USD'],
                            'EUR' => (float) $rates['EUR'],
                            'CAD' => (float) ($rates['CAD'] ?? 0),
                            'GBP' => (float) ($rates['GBP'] ?? 0),
                        ],
                        'error' => null,
                    ];

                    Cache::put($cacheKey, $result, now()->addMinutes(30));

                    return $result;
                }
            }

            return [
                'success' => false,
                'provider' => 'ExchangeRate-API / Frankfurter API',
                'endpoint' => $primaryUrl,
                'status_code' => $response->status(),
                'base' => 'MXN',
                'updated_at' => null,
                'rates_to_mxn' => [],
                'raw_rates' => [],
                'error' => 'El servicio externo respondió con código HTTP '.$response->status(),
            ];
        } catch (Throwable $e) {
            Log::error('Fallo en Web Service de tipo de cambio: '.$e->getMessage());

            return [
                'success' => false,
                'provider' => 'ExchangeRate-API / Frankfurter API',
                'endpoint' => $primaryUrl,
                'status_code' => null,
                'base' => 'MXN',
                'updated_at' => null,
                'rates_to_mxn' => [],
                'raw_rates' => [],
                'error' => 'Error de conexión con el servicio externo de divisas: '.$e->getMessage(),
            ];
        }
    }
}

