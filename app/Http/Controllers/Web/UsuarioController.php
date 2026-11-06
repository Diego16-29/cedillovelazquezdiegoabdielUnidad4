<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $request->query('buscar');
        $roleId = $request->query('role_id');

        $usuarios = User::with('role')
            ->when($buscar, function ($query, $termino) {
                $terminoLimpio = trim((string) $termino);
                $query->where(function ($q) use ($terminoLimpio) {
                    $q->where('name', 'like', "%{$terminoLimpio}%")
                        ->orWhere('email', 'like', "%{$terminoLimpio}%");
                });
            })
            ->when($roleId, fn ($query, $id) => $query->where('role_id', $id))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $roles = Role::orderBy('nombre')->get();

        return view('usuarios.index', [
            'usuarios' => $usuarios,
            'roles' => $roles,
            'buscar' => $buscar,
            'roleId' => $roleId,
        ]);
    }

    public function create(): View
    {
        $roles = Role::orderBy('nombre')->get();

        return view('usuarios.create', [
            'roles' => $roles,
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'telefono' => $datos['telefono'] ?? null,
            'role_id' => $datos['role_id'],
            'activo' => $request->boolean('activo', true),
            'password' => Hash::make($datos['password']),
            'email_verified_at' => now(),
        ]);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario registrado exitosamente.');
    }

    public function edit(User $usuario): View
    {
        $roles = Role::orderBy('nombre')->get();

        return view('usuarios.edit', [
            'usuario' => $usuario,
            'roles' => $roles,
        ]);
    }

    public function update(UpdateUserRequest $request, User $usuario): RedirectResponse
    {
        $datos = $request->validated();

        $payload = [
            'name' => $datos['name'],
            'email' => $datos['email'],
            'telefono' => $datos['telefono'] ?? null,
            'role_id' => $datos['role_id'],
            'activo' => $request->has('activo') ? $request->boolean('activo') : $usuario->activo,
        ];

        if (! empty($datos['password'])) {
            $payload['password'] = Hash::make($datos['password']);
        }

        if ($usuario->id === $request->user()->id && ! $payload['activo']) {
            return back()->with('error', 'No puede desactivar su propia cuenta de administrador en sesión.');
        }

        $usuario->update($payload);

        return redirect()->route('usuarios.index')
            ->with('success', 'Información del usuario actualizada correctamente.');
    }

    public function toggleActivo(Request $request, User $usuario): RedirectResponse
    {
        if ($usuario->id === $request->user()->id) {
            return back()->with('error', 'No puede desactivar su propia cuenta en sesión.');
        }

        $usuario->update([
            'activo' => ! $usuario->activo,
        ]);

        $estadoTexto = $usuario->activo ? 'activada' : 'desactivada';

        return redirect()->route('usuarios.index')
            ->with('success', "La cuenta de {$usuario->name} ha sido {$estadoTexto}.");
    }

    public function destroy(Request $request, User $usuario): RedirectResponse
    {
        if ($usuario->id === $request->user()->id) {
            return back()->with('error', 'No puede eliminar su propia cuenta en sesión.');
        }

        if ($usuario->ventas()->exists() || $usuario->movimientosInventario()->exists()) {
            $usuario->update(['activo' => false]);

            return redirect()->route('usuarios.index')
                ->with('warning', 'El usuario cuenta con historial operativo (ventas/inventario), por lo que su cuenta fue desactivada para preservar la integridad referencial.');
        }

        $usuario->delete();

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}

