<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ExchangeRateService;
use App\Services\ExternalMailService;
use App\Services\ReporteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ReporteService $reporteService,
        private readonly ExchangeRateService $exchangeRateService,
        private readonly ExternalMailService $externalMailService
    ) {}

    public function index(Request $request): View
    {
        $metricas = $this->reporteService->obtenerMetricasDashboard();
        $forzarRefresh = $request->boolean('refresh_fx');
        $tipoCambio = $this->exchangeRateService->obtenerTiposDeCambio($forzarRefresh);

        return view('dashboard.index', [
            'metricas' => $metricas,
            'tipoCambio' => $tipoCambio,
        ]);
    }

    public function enviarCorreoPrueba(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'destinatario' => ['required', 'email', 'max:150'],
            'asunto' => ['required', 'string', 'max:150'],
            'mensaje' => ['required', 'string', 'max:1000'],
            'proveedor' => ['nullable', 'in:resend,mailtrap'],
        ]);

        $html = "
            <div style='font-family: Inter, Arial, sans-serif; color: #1E293B; padding: 20px; border: 1px solid #E2E8F0; border-radius: 10px;'>
                <h3 style='color: #172033; margin-top: 0;'>Notificación Oficial SIGE Empresarial</h3>
                <p>".nl2br(e($validated['mensaje']))."</p>
                <hr style='border: none; border-top: 1px solid #E2E8F0; margin: 16px 0;'>
                <small style='color: #64748B;'>Enviado desde SIGE por ".e($request->user()->name).' ('.now()->format('d/m/Y H:i').')</small>
            </div>
        ';

        $resultado = $this->externalMailService->enviarCorreo(
            $validated['destinatario'],
            $validated['asunto'],
            $html,
            $validated['proveedor'] ?? null
        );

        return redirect()->route('dashboard')
            ->with('mail_service_response', $resultado)
            ->with(
                $resultado['success'] ? 'success' : 'warning',
                $resultado['message']
            );
    }
}

