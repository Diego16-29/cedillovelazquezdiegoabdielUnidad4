@extends('layouts.app')

@section('title', 'Reportes Ejecutivos')
@section('page_title', 'Centro de Reportes y Analítica')
@section('page_subtitle', 'Análisis de ventas por periodo, productos más vendidos, kardex y exportación a PDF/Excel')

@section('content')
    <!-- Barra de Filtros por Fecha y Botones de Exportación -->
    <div class="sige-card p-3 mb-4">
        <form method="GET" action="{{ route('reportes.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label small">Fecha Inicio</label>
                <input type="date" name="fecha_inicio" class="form-control" value="{{ $fechaInicio }}">
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label small">Fecha Fin</label>
                <input type="date" name="fecha_fin" class="form-control" value="{{ $fechaFin }}">
            </div>

            <div class="col-12 col-sm-6 col-md-2">
                <label class="form-label small">Método Pago</label>
                <select name="metodo_pago" class="form-select">
                    <option value="">Todos</option>
                    <option value="efectivo" {{ $metodoPago === 'efectivo' ? 'selected' : '' }}>Efectivo</option>
                    <option value="tarjeta" {{ $metodoPago === 'tarjeta' ? 'selected' : '' }}>Tarjeta</option>
                    <option value="transferencia" {{ $metodoPago === 'transferencia' ? 'selected' : '' }}>Transferencia</option>
                </select>
            </div>

            <div class="col-12 col-sm-6 col-md-4 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel-fill me-1"></i> Aplicar Filtros
                </button>

                <a href="{{ route('reportes.pdf', ['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin, 'metodo_pago' => $metodoPago]) }}"
                   class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Exportar PDF
                </a>

                <a href="{{ route('reportes.excel', ['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin, 'metodo_pago' => $metodoPago]) }}"
                   class="btn btn-outline-success">
                    <i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> Exportar Excel
                </a>
            </div>
        </form>
    </div>

    <!-- Tarjetas de Resumen del Periodo -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="sige-card p-3">
                <span class="text-muted small d-block">Ingresos Brutos del Periodo</span>
                <h3 class="h4 fw-bold text-primary mb-0 mt-1">${{ number_format($totalIngresosPeriodo, 2) }} MXN</h3>
                <small class="text-muted">{{ $ventas->count() }} transacciones registradas</small>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="sige-card p-3">
                <span class="text-muted small d-block">Impuestos Recaudados (IVA)</span>
                <h3 class="h4 fw-bold text-dark mb-0 mt-1">${{ number_format($totalImpuestosPeriodo, 2) }} MXN</h3>
                <small class="text-muted">Periodo {{ $fechaInicio }} al {{ $fechaFin }}</small>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="sige-card p-3">
                <span class="text-muted small d-block">Movimientos de Almacén</span>
                <h3 class="h4 fw-bold text-dark mb-0 mt-1">{{ $movimientos->count() }} operaciones</h3>
                <small class="text-muted">Entradas, salidas y ajustes auditados</small>
            </div>
        </div>
    </div>

    <!-- Gráficas Estadísticas -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-7">
            <div class="sige-card p-4 h-100">
                <h6 class="fw-bold mb-3 text-dark">Top Productos Más Vendidos (Unidades)</h6>
                <div style="height: 260px;">
                    <canvas id="topProductosChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-5">
            <div class="sige-card p-4 h-100">
                <h6 class="fw-bold mb-3 text-dark">Distribución por Método de Pago (MXN)</h6>
                <div style="height: 260px;">
                    <canvas id="metodosPagoChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla 1: Ventas por Periodo -->
    <div class="sige-card overflow-hidden mb-4">
        <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark">Reporte de Ventas en el Periodo ({{ $ventas->count() }})</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-sige">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Vendedor</th>
                        <th>Método</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">IVA</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventas as $venta)
                        <tr>
                            <td><a href="{{ route('ventas.show', $venta) }}" class="fw-semibold text-decoration-none">{{ $venta->folio }}</a></td>
                            <td class="small text-muted">{{ $venta->fecha_venta?->format('d/m/Y H:i') }}</td>
                            <td>{{ $venta->cliente?->nombre_completo }}</td>
                            <td class="small">{{ $venta->usuario?->name }}</td>
                            <td><span class="badge bg-light text-dark border text-capitalize">{{ $venta->metodo_pago }}</span></td>
                            <td class="text-end">${{ number_format((float) $venta->subtotal, 2) }}</td>
                            <td class="text-end">${{ number_format((float) $venta->impuestos, 2) }}</td>
                            <td class="text-end fw-bold">${{ number_format((float) $venta->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No se registraron ventas en el rango de fechas seleccionado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabla 2: Movimientos de Inventario -->
    <div class="sige-card overflow-hidden">
        <div class="p-3 px-4 border-bottom">
            <h6 class="fw-bold mb-0 text-dark">Movimientos de Inventario en el Periodo ({{ $movimientos->count() }})</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-sige">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>SKU / Producto</th>
                        <th>Tipo</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-center">Anterior &rarr; Nueva</th>
                        <th>Motivo</th>
                        <th>Responsable</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movimientos->take(25) as $mov)
                        <tr>
                            <td class="small text-muted">{{ $mov->fecha?->format('d/m/Y H:i') }}</td>
                            <td>
                                <code>{{ $mov->producto?->sku }}</code>
                                <span class="fw-medium ms-1">{{ $mov->producto?->nombre }}</span>
                            </td>
                            <td>
                                @if($mov->tipo_movimiento === 'entrada')
                                    <span class="badge badge-soft-success rounded-pill">Entrada</span>
                                @elseif($mov->tipo_movimiento === 'salida')
                                    <span class="badge badge-soft-danger rounded-pill">Salida</span>
                                @else
                                    <span class="badge badge-soft-warning rounded-pill">Ajuste</span>
                                @endif
                            </td>
                            <td class="text-center fw-bold">{{ $mov->cantidad }}</td>
                            <td class="text-center small">{{ $mov->existencia_anterior }} &rarr; <strong>{{ $mov->existencia_nueva }}</strong></td>
                            <td class="small text-muted">{{ $mov->motivo }}</td>
                            <td class="small">{{ $mov->usuario?->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Sin movimientos de inventario en el periodo seleccionado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const topNombres = @json($productosMasVendidos->pluck('nombre'));
        const topUnidades = @json($productosMasVendidos->pluck('total_unidades'));

        const ctxTop = document.getElementById('topProductosChart');
        if (ctxTop) {
            new Chart(ctxTop, {
                type: 'bar',
                data: {
                    labels: topNombres,
                    datasets: [{
                        label: 'Unidades Vendidas',
                        data: topUnidades,
                        backgroundColor: '#2563EB',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        const ctxMetodo = document.getElementById('metodosPagoChart');
        if (ctxMetodo) {
            new Chart(ctxMetodo, {
                type: 'doughnut',
                data: {
                    labels: ['Efectivo', 'Tarjeta', 'Transferencia'],
                    datasets: [{
                        data: [
                            {{ $ventasPorMetodo['efectivo'] }},
                            {{ $ventasPorMetodo['tarjeta'] }},
                            {{ $ventasPorMetodo['transferencia'] }}
                        ],
                        backgroundColor: ['#10B981', '#2563EB', '#172033']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }
    });
</script>
@endpush

