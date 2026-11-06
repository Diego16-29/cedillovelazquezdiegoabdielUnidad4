<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'No autenticado.',
                ], 401);
            }

            return redirect()->route('login');
        }

        if (! $user->activo) {
            if (! $request->is('api/*')) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => 'Su cuenta ha sido desactivada por el administrador.',
                ]);
            }

            return response()->json([
                'message' => 'Su cuenta se encuentra desactivada.',
            ], 403);
        }

        $user->loadMissing('role');

        if (! empty($roles) && ! $user->tieneRol($roles)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Acceso denegado: permisos insuficientes para este recurso.',
                ], 403);
            }

            abort(403, 'Acceso restringido: se requiere rol de '.implode(' o ', $roles).'.');
        }

        return $next($request);
    }
}

