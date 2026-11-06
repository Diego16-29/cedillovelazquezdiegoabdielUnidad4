<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Models\Cliente;
use App\Repositories\Contracts\ClienteRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function __construct(
        private readonly ClienteRepositoryInterface $clienteRepository
    ) {}

    public function index(Request $request): View
    {
        $buscar = $request->query('buscar');
        $clientes = $this->clienteRepository->paginate($buscar, 10);

        return view('clientes.index', [
            'clientes' => $clientes,
            'buscar' => $buscar,
        ]);
    }

    public function create(): View
    {
        return view('clientes.create');
    }

    public function store(StoreClienteRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo', true);

        $this->clienteRepository->create($datos);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente registrado exitosamente.');
    }

    public function show(Cliente $cliente): View
    {
        $clienteDetalle = $this->clienteRepository->findOrFail($cliente->id);

        return view('clientes.show', [
            'cliente' => $clienteDetalle,
        ]);
    }

    public function edit(Cliente $cliente): View
    {
        return view('clientes.edit', [
            'cliente' => $cliente,
        ]);
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente): RedirectResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $request->has('activo') ? $request->boolean('activo') : $cliente->activo;

        $this->clienteRepository->update($cliente, $datos);

        return redirect()->route('clientes.index')
            ->with('success', 'Información del cliente actualizada correctamente.');
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        if ($cliente->ventas()->exists()) {
            $cliente->update(['activo' => false]);

            return redirect()->route('clientes.index')
                ->with('warning', 'El cliente tiene historial de compras registrado; se marcó como inactivo para conservar el historial contable.');
        }

        $this->clienteRepository->delete($cliente);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado exitosamente.');
    }
}

