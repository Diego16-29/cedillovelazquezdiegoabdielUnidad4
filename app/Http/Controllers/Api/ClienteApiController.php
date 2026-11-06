<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Http\Resources\ClienteResource;
use App\Repositories\Contracts\ClienteRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClienteApiController extends Controller
{
    public function __construct(
        private readonly ClienteRepositoryInterface $clienteRepository
    ) {}

    public function index(Request $request): JsonResponse
    {
        $buscar = $request->query('buscar');
        $clientes = $this->clienteRepository->paginate($buscar, 15);

        return response()->json([
            'status' => 'success',
            'data' => ClienteResource::collection($clientes->items()),
            'meta' => [
                'current_page' => $clientes->currentPage(),
                'last_page' => $clientes->lastPage(),
                'per_page' => $clientes->perPage(),
                'total' => $clientes->total(),
            ],
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $cliente = $this->clienteRepository->findById($id);

        if (! $cliente) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cliente no encontrado.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => new ClienteResource($cliente),
        ], 200);
    }

    public function store(StoreClienteRequest $request): JsonResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo', true);

        $cliente = $this->clienteRepository->create($datos);

        return response()->json([
            'status' => 'success',
            'message' => 'Cliente registrado exitosamente.',
            'data' => new ClienteResource($cliente),
        ], 201);
    }

    public function update(UpdateClienteRequest $request, int $id): JsonResponse
    {
        $cliente = $this->clienteRepository->findById($id);

        if (! $cliente) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cliente no encontrado.',
            ], 404);
        }

        $actualizado = $this->clienteRepository->update($cliente, $request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Cliente actualizado exitosamente.',
            'data' => new ClienteResource($actualizado),
        ], 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $cliente = $this->clienteRepository->findById($id);

        if (! $cliente) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cliente no encontrado.',
            ], 404);
        }

        if ($cliente->ventas()->exists()) {
            $cliente->update(['activo' => false]);

            return response()->json([
                'status' => 'success',
                'message' => 'El cliente tiene historial de compras; fue marcado como inactivo.',
            ], 200);
        }

        $this->clienteRepository->delete($cliente);

        return response()->json([
            'status' => 'success',
            'message' => 'Cliente eliminado exitosamente.',
        ], 200);
    }
}

