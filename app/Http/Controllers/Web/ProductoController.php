<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Models\Categoria;
use App\Models\InventarioMovimiento;
use App\Models\Producto;
use App\Repositories\Contracts\ProductoRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function __construct(
        private readonly ProductoRepositoryInterface $productoRepository
    ) {}

    public function index(Request $request): View
    {
        $buscar = $request->query('buscar');
        $categoriaId = $request->filled('categoria_id') ? (int) $request->query('categoria_id') : null;
        $soloStockBajo = $request->boolean('bajo_stock');

        $productos = $this->productoRepository->paginate($buscar, $categoriaId, $soloStockBajo, 10);
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();

        return view('productos.index', [
            'productos' => $productos,
            'categorias' => $categorias,
            'buscar' => $buscar,
            'categoriaId' => $categoriaId,
            'soloStockBajo' => $soloStockBajo,
        ]);
    }

    public function create(): View
    {
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();

        return view('productos.create', [
            'categorias' => $categorias,
        ]);
    }

    public function store(StoreProductoRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $request->boolean('activo', true);

        $producto = $this->productoRepository->create($datos);

        if ($producto->existencias > 0) {
            InventarioMovimiento::create([
                'producto_id' => $producto->id,
                'user_id' => $request->user()->id,
                'tipo_movimiento' => InventarioMovimiento::TIPO_ENTRADA,
                'cantidad' => $producto->existencias,
                'existencia_anterior' => 0,
                'existencia_nueva' => $producto->existencias,
                'motivo' => 'Existencia inicial al dar de alta el producto',
                'fecha' => now(),
            ]);
        }

        return redirect()->route('productos.index')
            ->with('success', "Producto '{$producto->nombre}' (SKU: {$producto->sku}) registrado correctamente.");
    }

    public function show(Producto $producto): View
    {
        $productoDetalle = $this->productoRepository->findOrFail($producto->id);

        return view('productos.show', [
            'producto' => $productoDetalle,
        ]);
    }

    public function edit(Producto $producto): View
    {
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();

        return view('productos.edit', [
            'producto' => $producto,
            'categorias' => $categorias,
        ]);
    }

    public function update(UpdateProductoRequest $request, Producto $producto): RedirectResponse
    {
        $datos = $request->validated();
        $datos['activo'] = $request->has('activo') ? $request->boolean('activo') : $producto->activo;

        $this->productoRepository->update($producto, $datos);

        return redirect()->route('productos.index')
            ->with('success', "Producto '{$producto->nombre}' actualizado exitosamente.");
    }

    public function destroy(Producto $producto): RedirectResponse
    {
        if ($producto->detallesVenta()->exists()) {
            $producto->update(['activo' => false]);

            return redirect()->route('productos.index')
                ->with('warning', 'El producto tiene ventas asociadas; se desactivó del catálogo activo para conservar el historial de ventas.');
        }

        $this->productoRepository->delete($producto);

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }

    public function storeCategoria(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'unique:categorias,nombre'],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ]);

        Categoria::create([
            'nombre' => trim(strip_tags($validated['nombre'])),
            'descripcion' => isset($validated['descripcion']) ? trim(strip_tags($validated['descripcion'])) : null,
            'activo' => true,
        ]);

        return back()->with('success', 'Categoría creada exitosamente.');
    }
}

