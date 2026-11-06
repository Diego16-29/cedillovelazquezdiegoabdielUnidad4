<?php

namespace App\Services;

use App\Models\Cliente;
use App\Models\InventarioMovimiento;
use App\Models\Producto;
use App\Models\Venta;
use App\Models\VentaDetalle;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ReporteService
{
    /**
     * Obtiene todas las métricas e indicadores reales desde MySQL para el Dashboard principal.
     *
     * @return array<string, mixed>
     */
    public function obtenerMetricasDashboard(): array
    {
        $hoyInicio = Carbon::today()->startOfDay();
        $hoyFin = Carbon::today()->endOfDay();
        $mesInicio = Carbon::now()->startOfMonth();
        $mesFin = Carbon::now()->endOfMonth();

        $totalClientes = Cliente::count();
        $totalProductos = Producto::count();
        $productosBajoInventarioCount = Producto::conStockBajo()->count();

        $ventasDiaMonto = (float) Venta::where('estado', 'completada')
            ->whereBetween('fecha_venta', [$hoyInicio, $hoyFin])
            ->sum('total');

        $ventasDiaCantidad = Venta::where('estado', 'completada')
            ->whereBetween('fecha_venta', [$hoyInicio, $hoyFin])
            ->count();

        $ventasMesMonto = (float) Venta::where('estado', 'completada')
            ->whereBetween('fecha_venta', [$mesInicio, $mesFin])
            ->sum('total');

        $ventasMesCantidad = Venta::where('estado', 'completada')
            ->whereBetween('fecha_venta', [$mesInicio, $mesFin])
            ->count();

        // Serie de ventas de los últimos 7 días para gráfica Chart.js
        $labelsUltimosDias = [];
        $valoresUltimosDias = [];

        for ($i = 6; $i >= 0; $i--) {
            $fecha = Carbon::today()->subDays($i);
            $labelsUltimosDias[] = $fecha->format('d/m');
            $montoDia = (float) Venta::where('estado', 'completada')
                ->whereDate('fecha_venta', $fecha->toDateString())
                ->sum('total');
            $valoresUltimosDias[] = round($montoDia, 2);
        }

        $productosMasVendidos = $this->obtenerProductosMasVendidos(null, null, 5);

        $productosBajoStock = Producto::with('categoria')
            ->conStockBajo()
            ->orderBy('existencias')
            ->limit(6)
            ->get();

        $ultimasVentas = Venta::with(['cliente', 'usuario'])
            ->orderByDesc('fecha_venta')
            ->limit(5)
            ->get();

        $ultimosMovimientos = InventarioMovimiento::with(['producto', 'usuario'])
            ->orderByDesc('fecha')
            ->limit(5)
            ->get();

        return [
            'total_clientes' => $totalClientes,
            'total_productos' => $totalProductos,
            'productos_bajo_inventario' => $productosBajoInventarioCount,
            'ventas_dia_monto' => $ventasDiaMonto,
            'ventas_dia_cantidad' => $ventasDiaCantidad,
            'ventas_mes_monto' => $ventasMesMonto,
            'ventas_mes_cantidad' => $ventasMesCantidad,
            'grafica_labels' => $labelsUltimosDias,
            'grafica_valores' => $valoresUltimosDias,
            'productos_mas_vendidos' => $productosMasVendidos,
            'productos_bajo_stock' => $productosBajoStock,
            'ultimas_ventas' => $ultimasVentas,
            'ultimos_movimientos' => $ultimosMovimientos,
        ];
    }

    /**
     * Obtiene los productos más vendidos en un rango de fechas.
     */
    public function obtenerProductosMasVendidos(?string $fechaInicio = null, ?string $fechaFin = null, int $limite = 10): \Illuminate\Support\Collection
    {
        $query = VentaDetalle::query()
            ->select(
                'venta_detalles.producto_id',
                'productos.sku',
                'productos.nombre',
                DB::raw('SUM(venta_detalles.cantidad) as total_unidades'),
                DB::raw('SUM(venta_detalles.subtotal) as total_ingresos')
            )
            ->join('productos', 'productos.id', '=', 'venta_detalles.producto_id')
            ->join('ventas', 'ventas.id', '=', 'venta_detalles.venta_id')
            ->where('ventas.estado', 'completada');

        if ($fechaInicio) {
            $query->whereDate('ventas.fecha_venta', '>=', $fechaInicio);
        }

        if ($fechaFin) {
            $query->whereDate('ventas.fecha_venta', '<=', $fechaFin);
        }

        return $query
            ->groupBy('venta_detalles.producto_id', 'productos.sku', 'productos.nombre')
            ->orderByDesc('total_unidades')
            ->limit($limite)
            ->get();
    }

    /**
     * Obtiene las ventas filtradas por periodo y método de pago.
     */
    public function obtenerVentasPorPeriodo(?string $fechaInicio = null, ?string $fechaFin = null, ?string $metodoPago = null): Collection
    {
        return Venta::with(['cliente', 'usuario', 'detalles.producto'])
            ->when($fechaInicio, fn ($q) => $q->whereDate('fecha_venta', '>=', $fechaInicio))
            ->when($fechaFin, fn ($q) => $q->whereDate('fecha_venta', '<=', $fechaFin))
            ->when($metodoPago, fn ($q) => $q->where('metodo_pago', $metodoPago))
            ->orderByDesc('fecha_venta')
            ->get();
    }

    /**
     * Obtiene los movimientos de inventario filtrados por periodo y tipo.
     */
    public function obtenerMovimientosPorPeriodo(?string $fechaInicio = null, ?string $fechaFin = null, ?string $tipo = null): Collection
    {
        return InventarioMovimiento::with(['producto.categoria', 'usuario'])
            ->when($fechaInicio, fn ($q) => $q->whereDate('fecha', '>=', $fechaInicio))
            ->when($fechaFin, fn ($q) => $q->whereDate('fecha', '<=', $fechaFin))
            ->when($tipo, fn ($q) => $q->where('tipo_movimiento', $tipo))
            ->orderByDesc('fecha')
            ->get();
    }
}

