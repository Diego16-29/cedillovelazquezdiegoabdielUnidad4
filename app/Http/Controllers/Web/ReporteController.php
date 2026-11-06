<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ReporteService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteController extends Controller
{
    public function __construct(
        private readonly ReporteService $reporteService
    ) {}

    public function index(Request $request): View
    {
        $fechaInicio = $request->query('fecha_inicio', now()->subDays(30)->toDateString());
        $fechaFin = $request->query('fecha_fin', now()->toDateString());
        $metodoPago = $request->query('metodo_pago');
        $tipoMovimiento = $request->query('tipo_movimiento');

        $ventas = $this->reporteService->obtenerVentasPorPeriodo($fechaInicio, $fechaFin, $metodoPago);
        $productosMasVendidos = $this->reporteService->obtenerProductosMasVendidos($fechaInicio, $fechaFin, 10);
        $movimientos = $this->reporteService->obtenerMovimientosPorPeriodo($fechaInicio, $fechaFin, $tipoMovimiento);

        $totalIngresosPeriodo = (float) $ventas->where('estado', 'completada')->sum('total');
        $totalImpuestosPeriodo = (float) $ventas->where('estado', 'completada')->sum('impuestos');
        $ventasPorMetodo = [
            'efectivo' => (float) $ventas->where('metodo_pago', 'efectivo')->sum('total'),
            'tarjeta' => (float) $ventas->where('metodo_pago', 'tarjeta')->sum('total'),
            'transferencia' => (float) $ventas->where('metodo_pago', 'transferencia')->sum('total'),
        ];

        return view('reportes.index', [
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
            'metodoPago' => $metodoPago,
            'tipoMovimiento' => $tipoMovimiento,
            'ventas' => $ventas,
            'productosMasVendidos' => $productosMasVendidos,
            'movimientos' => $movimientos,
            'totalIngresosPeriodo' => $totalIngresosPeriodo,
            'totalImpuestosPeriodo' => $totalImpuestosPeriodo,
            'ventasPorMetodo' => $ventasPorMetodo,
        ]);
    }

    public function exportarPdf(Request $request): Response
    {
        $fechaInicio = $request->query('fecha_inicio', now()->subDays(30)->toDateString());
        $fechaFin = $request->query('fecha_fin', now()->toDateString());
        $metodoPago = $request->query('metodo_pago');

        $ventas = $this->reporteService->obtenerVentasPorPeriodo($fechaInicio, $fechaFin, $metodoPago);
        $productosMasVendidos = $this->reporteService->obtenerProductosMasVendidos($fechaInicio, $fechaFin, 10);
        $movimientos = $this->reporteService->obtenerMovimientosPorPeriodo($fechaInicio, $fechaFin);

        $pdf = Pdf::loadView('reportes.pdf', [
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
            'ventas' => $ventas,
            'productosMasVendidos' => $productosMasVendidos,
            'movimientos' => $movimientos,
            'totalIngresos' => (float) $ventas->sum('total'),
        ]);

        return $pdf->download("reporte-ejecutivo-sige-{$fechaInicio}-a-{$fechaFin}.pdf");
    }

    public function exportarExcel(Request $request): StreamedResponse
    {
        $fechaInicio = $request->query('fecha_inicio', now()->subDays(30)->toDateString());
        $fechaFin = $request->query('fecha_fin', now()->toDateString());
        $metodoPago = $request->query('metodo_pago');

        $ventas = $this->reporteService->obtenerVentasPorPeriodo($fechaInicio, $fechaFin, $metodoPago);

        $fileName = "reporte-ventas-sige-{$fechaInicio}-a-{$fechaFin}.csv";

        return response()->streamDownload(function () use ($ventas) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM para apertura directa en Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Folio',
                'Fecha Venta',
                'Cliente',
                'Email Cliente',
                'Vendedor',
                'Metodo de Pago',
                'Subtotal (MXN)',
                'Impuestos (MXN)',
                'Total (MXN)',
                'Estado',
            ]);

            foreach ($ventas as $venta) {
                fputcsv($handle, [
                    $venta->folio,
                    $venta->fecha_venta?->format('Y-m-d H:i:s'),
                    $venta->cliente?->nombre_completo ?? 'N/A',
                    $venta->cliente?->email ?? 'N/A',
                    $venta->usuario?->name ?? 'N/A',
                    ucfirst($venta->metodo_pago),
                    number_format((float) $venta->subtotal, 2, '.', ''),
                    number_format((float) $venta->impuestos, 2, '.', ''),
                    number_format((float) $venta->total, 2, '.', ''),
                    ucfirst($venta->estado),
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}

