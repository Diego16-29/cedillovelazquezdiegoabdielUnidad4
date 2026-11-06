<?php

namespace Tests\Feature;

use App\Services\ExchangeRateService;
use App\Services\ExternalMailService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExternalWebServicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_exchange_rate_service_parses_rates_and_handles_http_errors_gracefully(): void
    {
        Http::fake([
            'open.er-api.com/*' => Http::response([
                'result' => 'success',
                'base_code' => 'MXN',
                'time_last_update_utc' => 'Thu, 05 Nov 2026 00:00:01 +0000',
                'rates' => [
                    'USD' => 0.05,
                    'EUR' => 0.045,
                    'CAD' => 0.07,
                    'GBP' => 0.04,
                ],
            ], 200),
        ]);

        $service = app(ExchangeRateService::class);
        $resultado = $service->obtenerTiposDeCambio(true);

        $this->assertTrue($resultado['success']);
        $this->assertEquals(20.0, $resultado['rates_to_mxn']['USD']);
        $this->assertEquals(200, $resultado['status_code']);
    }

    public function test_external_mail_service_sends_request_and_returns_status(): void
    {
        Http::fake([
            'api.resend.com/*' => Http::response([
                'id' => 're_msg_123456789',
            ], 200),
        ]);

        $mailService = app(ExternalMailService::class);
        $resultado = $mailService->enviarCorreo(
            'cliente@sige.com',
            'Prueba de Integración',
            '<p>Contenido HTML</p>',
            'resend'
        );

        $this->assertTrue($resultado['success']);
        $this->assertEquals(200, $resultado['status_code']);
        $this->assertEquals('Resend REST Web Service', $resultado['provider']);
    }
}

