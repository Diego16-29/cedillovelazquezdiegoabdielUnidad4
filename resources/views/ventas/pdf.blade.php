<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante {{ $venta->folio }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1E293B; font-size: 12px; }
        .header { border-bottom: 2px solid #2563EB; padding-bottom: 12px; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; color: #172033; }
        .meta-box { background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #172033; color: #FFFFFF; padding: 8px; text-align: left; font-size: 11px; }
        td { padding: 8px; border-bottom: 1px solid #E2E8F0; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .totals { width: 260px; margin-left: auto; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">SIGE — Sistema Integral de Gestión Empresarial</div>
        <div>Comprobante Oficial de Venta | Folio: <strong>{{ $venta->folio }}</strong></div>
        <div>Fecha: {{ $venta->fecha_venta?->format('d/m/Y H:i:s') }}</div>
    </div>

    <div class="meta-box">
        <strong>Cliente:</strong> {{ $venta->cliente?->nombre_completo }} ({{ $venta->cliente?->email }})<br>
        <strong>Teléfono:</strong> {{ $venta->cliente?->telefono }} | <strong>Dirección:</strong> {{ $venta->cliente?->direccion }}<br>
        <strong>Atendió:</strong> {{ $venta->usuario?->name }} | <strong>Método de Pago:</strong> {{ ucfirst($venta->metodo_pago) }}
    </div>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Producto</th>
                <th class="text-center">Cant.</th>
                <th class="text-right">Precio Unit.</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($venta->detalles as $det)
                <tr>
                    <td>{{ $det->producto?->sku }}</td>
                    <td>{{ $det->producto?->nombre }}</td>
                    <td class="text-center">{{ $det->cantidad }}</td>
                    <td class="text-right">${{ number_format((float) $det->precio_unitario, 2) }}</td>
                    <td class="text-right">${{ number_format((float) $det->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td><strong>Subtotal:</strong></td>
            <td class="text-right">${{ number_format((float) $venta->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td><strong>IVA (16%):</strong></td>
            <td class="text-right">${{ number_format((float) $venta->impuestos, 2) }}</td>
        </tr>
        <tr>
            <td><strong>TOTAL MXN:</strong></td>
            <td class="text-right"><strong>${{ number_format((float) $venta->total, 2) }}</strong></td>
        </tr>
    </table>
</body>
</html>

