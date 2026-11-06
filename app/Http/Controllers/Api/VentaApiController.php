<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVentaRequest;
use App\Http\Resources\VentaResource;
use App\Repositories\Contracts\VentaRepositoryInterface;
use App\Services\VentaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class VentaApiController extends Controller
{
    public function __construct(
        private readonly VentaRepositoryInterface $ventaRepository,
        private readonly VentaService $ventaService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $buscar = $request->query('buscar');
        $metodoPago = $request->query('metodo_pago');

        $ventas = $this->ventaRepository->paginate($buscar, $metodoPago, 15);

        return response()->json([
            'status' => 'success',
            'data' => VentaResource::collection($ventas->items()),
            'meta' => [
                'current_page' => $ventas->currentPage(),
                'last_page' => $ventas->lastPage(),
                'per_page' => $ventas->perPage(),
                'total' => $ventas->total(),
            ],
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $venta = $this->ventaRepository->findById($id);

        if (! $venta) {
            return response()->json([
                'status' => 'error',
                'message' => 'Venta no encontrada.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => new VentaResource($venta),
        ], 200);
    }

    public function store(StoreVentaRequest $request): JsonResponse
    {
        try {
            $venta = $this->ventaService->registrarVenta(
                $request->validated(),
                $request->user()->id
            );

            return response()->json([
                'status' => 'success',
                'message' => 'Venta registrada exitosamente.',
                'data' => new VentaResource($venta),
            ], 201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}

