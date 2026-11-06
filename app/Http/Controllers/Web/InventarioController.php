<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventarioMovimientoRequest;
use App\Models\InventarioMovimiento;
use App\Repositories\Contracts\ProductoRepositoryInterface;
use App\Services\InventarioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class InventarioController extends Controller
{
    public function __construct(
        private readonly InventarioService $inventarioService,
        private readonly ProductoRepositoryInterface $productoRepository
    ) {}

    public function index(Request $request): View
    {
        $tipo = $request->query('tipo');
        $productoId = $request->filled('producto_id') ? (int) $request->query('producto_id') : null;

        $movimientos = InventarioMovimiento::with(['producto.categoria', 'usuario'])
            ->when($tipo, fn ($q) => $q->where('tipo_movimiento', $tipo))
            ->when($productoId, fn ($q) => $q->where('producto_id', $productoId))
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $productos = $this->productoRepository->allActivos();
        $alertasBajoStock = $this->productoRepository->conStockBajo();

        return view('inventario.index', [
            'movimientos' => $movimientos,
            'productos' => $productos,
            'alertasBajoStock' => $alertasBajoStock,
            'tipo' => $tipo,
            'productoId' => $productoId,
        ]);
    }

    public function store(StoreInventarioMovimientoRequest $request): RedirectResponse
    {
        try {
            $movimiento = $this->inventarioService->registrarMovimiento(
                $request->validated(),
                $request->user()->id
            );

            return redirect()->route('inventario.index')
                ->with(
                    'success',
                    "Movimiento de {$movimiento->tipo_movimiento} registrado correctamente. Nueva existencia: {$movimiento->existencia_nueva} unidades."
                );
        } catch (InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}

