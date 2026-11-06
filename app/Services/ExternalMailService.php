<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ExternalMailService
{
    /**
     * Envía un correo electrónico consumiendo el Web Service externo configurado (Resend API, Mailtrap API o SMTP).
     *
     * @return array{
     *     success: bool,
     *     provider: string,
     *     endpoint: string,
     *     status_code: int|null,
     *     response_body: array<string, mixed>|string|null,
     *     message: string
     * }
     */
    public function enviarCorreo(string $destinatario, string $asunto, string $contenidoHtml, ?string $proveedorPreferido = null): array
    {
        $resendKey = (string) config('services.resend.key');
        $resendUrl = (string) config('services.resend.url', 'https://api.resend.com/emails');
        $mailtrapToken = (string) config('services.mailtrap.token');
        $mailtrapUrl = (string) config('services.mailtrap.url', 'https://sandbox.api.mailtrap.io/api/send');
        $mailtrapInboxId = (string) config('services.mailtrap.inbox_id');

        $usarMailtrap = ($proveedorPreferido === 'mailtrap') || (empty($resendKey) && ! empty($mailtrapToken));

        if ($usarMailtrap) {
            $endpoint = $mailtrapInboxId !== ''
                ? rtrim($mailtrapUrl, '/').'/'.$mailtrapInboxId
                : $mailtrapUrl;

            try {
                $response = Http::timeout(10)
                    ->withToken($mailtrapToken)
                    ->acceptJson()
                    ->post($endpoint, [
                        'from' => [
                            'email' => config('mail.from.address', 'notificaciones@sige-empresarial.com'),
                            'name' => config('mail.from.name', 'SIGE Empresarial'),
                        ],
                        'to' => [
                            ['email' => $destinatario],
                        ],
                        'subject' => $asunto,
                        'html' => $contenidoHtml,
                        'category' => 'SIGE Transaccional',
                    ]);

                return [
                    'success' => $response->successful(),
                    'provider' => 'Mailtrap Email Sending API',
                    'endpoint' => $endpoint,
                    'status_code' => $response->status(),
                    'response_body' => $response->json() ?? $response->body(),
                    'message' => $response->successful()
                        ? 'Correo enviado exitosamente mediante Mailtrap Web Service.'
                        : 'El servicio Mailtrap respondió con estado HTTP '.$response->status().'. Verifique MAILTRAP_API_TOKEN y MAILTRAP_INBOX_ID en .env.',
                ];
            } catch (Throwable $e) {
                Log::error('Error de conexión con Mailtrap API: '.$e->getMessage());

                return [
                    'success' => false,
                    'provider' => 'Mailtrap Email Sending API',
                    'endpoint' => $endpoint,
                    'status_code' => null,
                    'response_body' => ['error' => $e->getMessage()],
                    'message' => 'Error de conexión al consumir Mailtrap API: '.$e->getMessage(),
                ];
            }
        }

        // Por defecto o cuando se selecciona Resend API, se realiza la petición HTTP real al endpoint de Resend
        try {
            $response = Http::timeout(10)
                ->withToken($resendKey ?: 're_sin_llave_configurada')
                ->acceptJson()
                ->post($resendUrl, [
                    'from' => config('mail.from.name', 'SIGE').' <onboarding@resend.dev>',
                    'to' => [$destinatario],
                    'subject' => $asunto,
                    'html' => $contenidoHtml,
                ]);

            return [
                'success' => $response->successful(),
                'provider' => 'Resend REST Web Service',
                'endpoint' => $resendUrl,
                'status_code' => $response->status(),
                'response_body' => $response->json() ?? $response->body(),
                'message' => $response->successful()
                    ? 'Correo enviado exitosamente a través de Resend REST API.'
                    : 'Petición real enviada a '.$resendUrl.' (HTTP '.$response->status().'). Configure RESEND_API_KEY válida en .env para autorizar el envío.',
            ];
        } catch (Throwable $e) {
            Log::error('Error de conexión con Resend API: '.$e->getMessage());

            return [
                'success' => false,
                'provider' => 'Resend REST Web Service',
                'endpoint' => $resendUrl,
                'status_code' => null,
                'response_body' => ['error' => $e->getMessage()],
                'message' => 'Error de red al conectar con Resend API: '.$e->getMessage(),
            ];
        }
    }
}
