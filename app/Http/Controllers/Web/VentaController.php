<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVentaRequest;
use App\Models\Venta;
use App\Repositories\Contracts\ClienteRepositoryInterface;
use App\Repositories\Contracts\ProductoRepositoryInterface;
use App\Repositories\Contracts\VentaRepositoryInterface;
use App\Services\VentaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use InvalidArgumentException;

class VentaController extends Controller
{
    public function __construct(
        private readonly VentaRepositoryInterface $ventaRepository,
        private readonly ClienteRepositoryInterface $clienteRepository,
        private readonly ProductoRepositoryInterface $productoRepository,
        private readonly VentaService $ventaService
    ) {}

    public function index(Request $request): View
    {
        $buscar = $request->query('buscar');
        $metodoPago = $request->query('metodo_pago');

        $ventas = $this->ventaRepository->paginate($buscar, $metodoPago, 10);

        return view('ventas.index', [
            'ventas' => $ventas,
            'buscar' => $buscar,
            'metodoPago' => $metodoPago,
        ]);
    }

    public function create(): View
    {
        $clientes = $this->clienteRepository->allActivos();
        $productos = $this->productoRepository->allActivos();

        return view('ventas.create', [
            'clientes' => $clientes,
            'productos' => $productos,
        ]);
    }

    public function store(StoreVentaRequest $request): RedirectResponse
    {
        try {
            $venta = $this->ventaService->registrarVenta(
                $request->validated(),
                $request->user()->id
            );

            return redirect()->route('ventas.show', $venta)
                ->with('success', "Venta registrada exitosamente con folio {$venta->folio}. Las existencias del inventario han sido actualizadas.");
        } catch (InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show(Venta $venta): View
    {
        $ventaDetalle = $this->ventaRepository->findOrFail($venta->id);

        return view('ventas.show', [
            'venta' => $ventaDetalle,
        ]);
    }

    public function descargarComprobantePdf(Venta $venta): Response
    {
        $ventaDetalle = $this->ventaRepository->findOrFail($venta->id);

        $pdf = Pdf::loadView('ventas.pdf', [
            'venta' => $ventaDetalle,
        ]);

        return $pdf->download("comprobante-{$ventaDetalle->folio}.pdf");
    }
}

