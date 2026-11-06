<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use App\Services\ExternalMailService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Bienvenido al Sistema Integral de Gestión Empresarial (SIGE).');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Ha cerrado sesión correctamente.');
    }

    public function showForgotPasswordForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request, ExternalMailService $mailService): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.exists' => 'No encontramos ninguna cuenta registrada con ese correo electrónico.',
        ]);

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $validated['email']],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $validated['email'],
        ]);

        $html = "
            <div style='font-family: Inter, Arial, sans-serif; color: #1E293B; max-width: 560px; margin: 0 auto; padding: 24px; border: 1px solid #E2E8F0; border-radius: 12px;'>
                <h2 style='color: #172033; margin-top: 0;'>Recuperación de Contraseña - SIGE</h2>
                <p>Se ha solicitado restablecer la contraseña para la cuenta <strong>{$validated['email']}</strong>.</p>
                <p><a href='{$resetUrl}' style='display: inline-block; background: #2563EB; color: #FFFFFF; text-decoration: none; padding: 10px 20px; border-radius: 8px; font-weight: 600;'>Restablecer Contraseña</a></p>
                <p style='font-size: 12px; color: #64748B;'>Enlace directo: {$resetUrl}</p>
            </div>
        ";

        $resultadoMail = $mailService->enviarCorreo(
            $validated['email'],
            'Recuperación de Contraseña - SIGE Empresarial',
            $html
        );

        return back()
            ->with('status', 'Se ha generado el enlace de recuperación para su cuenta.')
            ->with('reset_link_demo', $resetUrl)
            ->with('mail_service_response', $resultadoMail);
    }

    public function showResetPasswordForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $validated['email'])
            ->first();

        if (! $record || ! Hash::check($validated['token'], $record->token)) {
            return back()->withErrors([
                'email' => 'El token de recuperación es inválido o ha expirado.',
            ]);
        }

        $user = User::where('email', $validated['email'])->firstOrFail();
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

        return redirect()->route('login')
            ->with('success', 'Su contraseña ha sido actualizada exitosamente. Ahora puede iniciar sesión.');
    }
}

