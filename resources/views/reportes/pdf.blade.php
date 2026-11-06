<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Ejecutivo SIGE</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1E293B; font-size: 11px; }
        .header { border-bottom: 2px solid #172033; padding-bottom: 10px; margin-bottom: 16px; }
        .title { font-size: 16px; font-weight: bold; color: #172033; }
        h3 { font-size: 13px; color: #2563EB; margin-top: 18px; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th { background: #172033; color: #FFFFFF; padding: 6px; text-align: left; font-size: 10px; }
        td { padding: 6px; border-bottom: 1px solid #E2E8F0; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">SIGE — Reporte Ejecutivo de Operaciones</div>
        <div>Periodo consultado: <strong>{{ $fechaInicio }}</strong> al <strong>{{ $fechaFin }}</strong> | Generado: {{ now()->format('d/m/Y H:i') }}</div>
        <div>Total de Ingresos del Periodo: <strong>${{ number_format($totalIngresos, 2) }} MXN</strong> ({{ $ventas->count() }} ventas)</div>
    </div>

    <h3>1. Productos Más Vendidos</h3>
    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Producto</th>
                <th class="text-center">Unidades Vendidas</th>
                <th class="text-right">Ingresos (MXN)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productosMasVendidos as $prod)
                <tr>
                    <td>{{ $prod->sku }}</td>
                    <td>{{ $prod->nombre }}</td>
                    <td class="text-center">{{ $prod->total_unidades }}</td>
                    <td class="text-right">${{ number_format((float) $prod->total_ingresos, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Sin registros.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>2. Detalle de Ventas del Periodo</h3>
    <table>
        <thead>
            <tr>
                <th>Folio</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Método</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">IVA</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ventas as $venta)
                <tr>
                    <td>{{ $venta->folio }}</td>
                    <td>{{ $venta->fecha_venta?->format('d/m/Y H:i') }}</td>
                    <td>{{ $venta->cliente?->nombre_completo }}</td>
                    <td>{{ ucfirst($venta->metodo_pago) }}</td>
                    <td class="text-right">${{ number_format((float) $venta->subtotal, 2) }}</td>
                    <td class="text-right">${{ number_format((float) $venta->impuestos, 2) }}</td>
                    <td class="text-right"><strong>${{ number_format((float) $venta->total, 2) }}</strong></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Sin ventas en el periodo.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

