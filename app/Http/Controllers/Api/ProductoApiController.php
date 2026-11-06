<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Models\InventarioMovimiento;
use App\Repositories\Contracts\ProductoRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductoApiController extends Controller
{
    public function __construct(
        private readonly ProductoRepositoryInterface $productoRepository
    ) {}

    public function index(Request $request): JsonResponse
    {
        $buscar = $request->query('buscar');
        $categoriaId = $request->filled('categoria_id') ? (int) $request->query('categoria_id') : null;
        $soloStockBajo = $request->boolean('bajo_stock');

        $productos = $this->productoRepository->paginate($buscar, $categoriaId, $soloStockBajo, 15);

        return response()->json([
            'status' => 'success',
            'data' => ProductoResource::collection($productos->items()),
            'meta' => [
                'current_page' => $productos->currentPage(),
                'last_page' => $productos->lastPage(),
                'per_page' => $productos->perPage(),
                'total' => $productos->total(),
            ],
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $producto = $this->productoRepository->findById($id);

        if (! $producto) {
            return response()->json([
                'status' => 'error',
                'message' => 'Producto no encontrado.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => new ProductoResource($producto),
        ], 200);
    }

    public function store(StoreProductoRequest $request): JsonResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo', true);

        $producto = $this->productoRepository->create($datos);
        $producto->load('categoria');

        if ($producto->existencias > 0 && $request->user()) {
            InventarioMovimiento::create([
                'producto_id' => $producto->id,
                'user_id' => $request->user()->id,
                'tipo_movimiento' => InventarioMovimiento::TIPO_ENTRADA,
                'cantidad' => $producto->existencias,
                'existencia_anterior' => 0,
                'existencia_nueva' => $producto->existencias,
                'motivo' => 'Alta de producto vía API REST',
                'fecha' => now(),
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Producto creado exitosamente.',
            'data' => new ProductoResource($producto),
        ], 201);
    }

    public function update(UpdateProductoRequest $request, int $id): JsonResponse
    {
        $producto = $this->productoRepository->findById($id);

        if (! $producto) {
            return response()->json([
                'status' => 'error',
                'message' => 'Producto no encontrado.',
            ], 404);
        }

        $actualizado = $this->productoRepository->update($producto, $request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Producto actualizado exitosamente.',
            'data' => new ProductoResource($actualizado),
        ], 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $producto = $this->productoRepository->findById($id);

        if (! $producto) {
            return response()->json([
                'status' => 'error',
                'message' => 'Producto no encontrado.',
            ], 404);
        }

        if ($producto->detallesVenta()->exists()) {
            $producto->update(['activo' => false]);

            return response()->json([
                'status' => 'success',
                'message' => 'El producto cuenta con ventas registradas, por lo que fue desactivado lógicamente.',
            ], 200);
        }

        $this->productoRepository->delete($producto);

        return response()->json([
            'status' => 'success',
            'message' => 'Producto eliminado exitosamente.',
        ], 200);
    }
}

