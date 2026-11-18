@extends('layouts.app')

@section('title', 'Dashboard Ejecutivo')
@section('page_title', 'Dashboard Ejecutivo')
@section('page_subtitle', 'Resumen general de operaciones, inventario, ventas y servicios externos en tiempo real')

@section('content')
    <!-- Banner Ejecutivo SaaS de Bienvenida y Accesos Rápidos -->
    <div class="sige-hero-banner p-4 mb-4">
        <div class="row align-items-center justify-content-between g-3">
            <div class="col-12 col-lg-7">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-white bg-opacity-10 text-white border border-light border-opacity-25 rounded-pill px-3 py-1">
                        <i class="bi bi-shield-check me-1 text-info"></i>Panel Corporativo SIGE
                    </span>
                    <span class="badge bg-success bg-opacity-25 text-white border border-success border-opacity-25 rounded-pill px-3 py-1">
                        {{ auth()->user()?->role?->nombre ?? 'Usuario Activo' }}
                    </span>
                </div>
                <h2 class="h4 fw-bold mb-1 text-white">Bienvenido de nuevo, {{ auth()->user()?->name }}</h2>
                <p class="text-white-50 small mb-0">
                    Monitoreo en tiempo real de facturación, existencias en almacén, divisas internacionales y servicios externos conectados a MySQL.
                </p>
            </div>
            <div class="col-12 col-lg-auto d-flex flex-wrap gap-2">
                <a href="{{ route('ventas.create') }}" class="btn btn-light fw-semibold btn-sm px-3 py-2 shadow-sm">
                    <i class="bi bi-cart-plus-fill text-primary me-1"></i> Punto de Venta (POS)
                </a>
                <a href="{{ route('productos.create') }}" class="btn btn-outline-light btn-sm px-3 py-2">
                    <i class="bi bi-box-seam me-1"></i> + Producto
                </a>
                <a href="{{ route('clientes.create') }}" class="btn btn-outline-light btn-sm px-3 py-2">
                    <i class="bi bi-person-plus me-1"></i> + Cliente
                </a>
                <a href="{{ route('reportes.index') }}" class="btn btn-outline-light btn-sm px-3 py-2">
                    <i class="bi bi-file-earmark-bar-graph me-1"></i> Reportes
                </a>
            </div>
        </div>
    </div>

    <!-- Tarjetas Estadísticas Principales -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl">
            <div class="sige-card sige-stat-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small fw-medium d-block mb-1">Ventas del Día</span>
                        <h3 class="h4 fw-bold mb-1 text-dark">${{ number_format($metricas['ventas_dia_monto'], 2) }}</h3>
                        <span class="badge badge-soft-success rounded-pill">{{ $metricas['ventas_dia_cantidad'] }} operaciones hoy</span>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <div class="sige-card sige-stat-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small fw-medium d-block mb-1">Ventas del Mes</span>
                        <h3 class="h4 fw-bold mb-1 text-dark">${{ number_format($metricas['ventas_mes_monto'], 2) }}</h3>
                        <span class="badge badge-soft-primary rounded-pill">{{ $metricas['ventas_mes_cantidad'] }} ventas en el mes</span>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <div class="sige-card sige-stat-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small fw-medium d-block mb-1">Total Clientes</span>
                        <h3 class="h4 fw-bold mb-1 text-dark">{{ number_format($metricas['total_clientes']) }}</h3>
                        <a href="{{ route('clientes.index') }}" class="small text-decoration-none text-primary">Ver directorio &rarr;</a>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <div class="sige-card sige-stat-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small fw-medium d-block mb-1">Total Productos</span>
                        <h3 class="h4 fw-bold mb-1 text-dark">{{ number_format($metricas['total_productos']) }}</h3>
                        <a href="{{ route('productos.index') }}" class="small text-decoration-none text-primary">Ver catálogo &rarr;</a>
                    </div>
                    <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-12 col-xl">
            <div class="sige-card sige-stat-card p-3 h-100 {{ $metricas['productos_bajo_inventario'] > 0 ? 'border-danger border-opacity-50' : '' }}">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small fw-medium d-block mb-1">Bajo Inventario</span>
                        <h3 class="h4 fw-bold mb-1 {{ $metricas['productos_bajo_inventario'] > 0 ? 'text-danger' : 'text-dark' }}">
                            {{ number_format($metricas['productos_bajo_inventario']) }}
                        </h3>
                        <a href="{{ route('inventario.index') }}" class="small text-decoration-none text-danger fw-medium">Atender alertas &rarr;</a>
                    </div>
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Integración de Web Services de Terceros -->
    <div class="row g-4 mb-4">
        <!-- Web Service 1: API de Tipo de Cambio en Tiempo Real -->
        <div class="col-12 col-lg-7">
            <div class="sige-card p-4 h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge badge-soft-primary px-2 py-1">Web Service Externo #1</span>
                            <h5 class="fw-bold mb-0 text-dark">Tipo de Cambio Internacional (Base MXN)</h5>
                        </div>
                        <small class="text-muted">
                            Proveedor: <strong>{{ $tipoCambio['provider'] }}</strong>
                            @if($tipoCambio['status_code'])
                                &bull; Estado HTTP: <span class="badge bg-success">{{ $tipoCambio['status_code'] }} OK</span>
                            @endif
                        </small>
                    </div>
                    <a href="{{ route('dashboard', ['refresh_fx' => 1]) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-arrow-clockwise me-1"></i> Actualizar en Vivo
                    </a>
                </div>

                @if($tipoCambio['success'])
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-3 bg-light border text-center">
                                <div class="small text-muted fw-semibold">USD / MXN</div>
                                <div class="fs-5 fw-bold text-primary my-1">${{ number_format($tipoCambio['rates_to_mxn']['USD'] ?? 0, 2) }}</div>
                                <small class="text-secondary" style="font-size: 0.72rem;">1 USD en Pesos</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-3 bg-light border text-center">
                                <div class="small text-muted fw-semibold">EUR / MXN</div>
                                <div class="fs-5 fw-bold text-dark my-1">${{ number_format($tipoCambio['rates_to_mxn']['EUR'] ?? 0, 2) }}</div>
                                <small class="text-secondary" style="font-size: 0.72rem;">1 EUR en Pesos</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-3 bg-light border text-center">
                                <div class="small text-muted fw-semibold">CAD / MXN</div>
                                <div class="fs-5 fw-bold text-dark my-1">${{ number_format($tipoCambio['rates_to_mxn']['CAD'] ?? 0, 2) }}</div>
                                <small class="text-secondary" style="font-size: 0.72rem;">1 CAD en Pesos</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-3 bg-light border text-center">
                                <div class="small text-muted fw-semibold">GBP / MXN</div>
                                <div class="fs-5 fw-bold text-dark my-1">${{ number_format($tipoCambio['rates_to_mxn']['GBP'] ?? 0, 2) }}</div>
                                <small class="text-secondary" style="font-size: 0.72rem;">1 GBP en Pesos</small>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 d-flex flex-wrap justify-content-between align-items-center small text-muted">
                        <span><i class="bi bi-link-45deg"></i> Endpoint: <code>{{ $tipoCambio['endpoint'] }}</code></span>
                        <span><i class="bi bi-clock"></i> Actualizado: {{ $tipoCambio['updated_at'] }}</span>
                    </div>
                @else
                    <div class="alert alert-warning mb-0 small">
                        <i class="bi bi-wifi-off me-1"></i>
                        <strong>Aviso de Conexión con Servicio Externo:</strong> {{ $tipoCambio['error'] }}
                        <div class="mt-1">Endpoint consultado: <code>{{ $tipoCambio['endpoint'] }}</code></div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Web Service 2: Servicio Externo de Correo Electrónico (Resend / Mailtrap) -->
        <div class="col-12 col-lg-5">
            <div class="sige-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <span class="badge badge-soft-success px-2 py-1">Web Service Externo #2</span>
                        <h5 class="fw-bold mb-0 mt-1 text-dark">Despacho de Correo Transaccional</h5>
                    </div>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalCorreoPrueba">
                        <i class="bi bi-envelope-paper me-1"></i> Probar Envío
                    </button>
                </div>
                <p class="text-muted small mb-3">
                    Integración directa vía HTTP REST con <strong>Resend API</strong> (<code>api.resend.com/emails</code>) y <strong>Mailtrap Send API</strong> (<code>sandbox.api.mailtrap.io</code>).
                </p>

                @if(session('mail_service_response'))
                    @php($mailRes = session('mail_service_response'))
                    <div class="p-3 rounded-3 bg-light border small">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-dark">{{ $mailRes['provider'] }}</span>
                            <span class="badge {{ $mailRes['success'] ? 'bg-success' : 'bg-warning text-dark' }}">
                                HTTP {{ $mailRes['status_code'] ?? 'ERR' }}
                            </span>
                        </div>
                        <div class="text-muted mb-1" style="font-size: 0.78rem;">Endpoint: <code>{{ $mailRes['endpoint'] }}</code></div>
                        <pre class="mb-0 p-2 bg-dark text-light rounded" style="font-size: 0.72rem; max-height: 95px; overflow-y: auto;">{{ is_array($mailRes['response_body']) ? json_encode($mailRes['response_body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : $mailRes['response_body'] }}</pre>
                    </div>
                @else
                    <div class="p-3 rounded-3 bg-light border small text-muted">
                        <div class="d-flex align-items-center gap-2 mb-1 text-dark fw-medium">
                            <i class="bi bi-check2-circle text-success"></i>
                            <span>Listo para demostración de envío en tiempo real</span>
                        </div>
                        Haga clic en <strong>"Probar Envío"</strong> para ejecutar una petición real hacia Resend o Mailtrap y visualizar el código HTTP y payload devuelto por el servidor externo.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Gráfica de Ventas y Productos Más Vendidos -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-8">
            <div class="sige-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Comportamiento de Ventas (Últimos 7 Días)</h5>
                        <small class="text-muted">Ingresos diarios facturados en pesos mexicanos (MXN)</small>
                    </div>
                    <a href="{{ route('reportes.index') }}" class="btn btn-sm btn-light border">
                        <i class="bi bi-bar-chart me-1"></i> Reporte Completo
                    </a>
                </div>
                <div style="height: 290px;">
                    <canvas id="ventasChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="sige-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Productos Más Vendidos</h5>
                        <small class="text-muted">Ranking por volumen de unidades</small>
                    </div>
                </div>

                @forelse($metricas['productos_mas_vendidos'] as $item)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div class="text-truncate me-2">
                            <div class="fw-semibold small text-dark text-truncate">{{ $item->nombre }}</div>
                            <small class="text-muted"><code>{{ $item->sku }}</code></small>
                        </div>
                        <div class="text-end">
                            <span class="badge badge-soft-primary rounded-pill">{{ $item->total_unidades }} uds.</span>
                            <div class="small fw-semibold text-dark mt-1">${{ number_format((float) $item->total_ingresos, 2) }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Aún no se registran ventas completadas.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Alertas de Bajo Stock y Actividad Reciente -->
    <div class="row g-4">
        <!-- Alertas de Inventario Bajo -->
        <div class="col-12 col-lg-6">
            <div class="sige-card overflow-hidden h-100">
                <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-exclamation-diamond-fill text-danger me-1"></i>
                            Productos con Bajo Inventario
                        </h6>
                    </div>
                    <a href="{{ route('inventario.index') }}" class="small text-decoration-none">Reabastecer &rarr;</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sige">
                        <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Producto</th>
                                <th class="text-center">Existencia</th>
                                <th class="text-center">Mínimo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($metricas['productos_bajo_stock'] as $prod)
                                <tr>
                                    <td><code>{{ $prod->sku }}</code></td>
                                    <td class="fw-medium">{{ $prod->nombre }}</td>
                                    <td class="text-center">
                                        <span class="badge badge-soft-danger rounded-pill px-2">{{ $prod->existencias }}</span>
                                    </td>
                                    <td class="text-center text-muted">{{ $prod->stock_minimo }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bi bi-check-circle text-success me-1"></i> Todos los productos cuentan con stock óptimo.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Actividad Reciente (Ventas y Movimientos) -->
        <div class="col-12 col-lg-6">
            <div class="sige-card overflow-hidden h-100">
                <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-activity text-primary me-1"></i>
                        Actividad Reciente en Base de Datos
                    </h6>
                    <a href="{{ route('ventas.index') }}" class="small text-decoration-none">Ver historial &rarr;</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sige">
                        <thead>
                            <tr>
                                <th>Folio / Operación</th>
                                <th>Cliente / Detalle</th>
                                <th>Fecha</th>
                                <th class="text-end">Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($metricas['ultimas_ventas'] as $venta)
                                <tr>
                                    <td>
                                        <a href="{{ route('ventas.show', $venta) }}" class="fw-semibold text-decoration-none text-primary">
                                            {{ $venta->folio }}
                                        </a>
                                    </td>
                                    <td>{{ $venta->cliente?->nombre_completo ?? 'Cliente General' }}</td>
                                    <td class="text-muted small">{{ $venta->fecha_venta?->format('d/m/Y H:i') }}</td>
                                    <td class="text-end fw-bold">${{ number_format((float) $venta->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Sin actividad reciente.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Probar el Web Service Externo de Correo -->
    <div class="modal fade" id="modalCorreoPrueba" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-send-check text-primary me-1"></i>
                        Probar Web Service de Correo Electrónico
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <form method="POST" action="{{ route('dashboard.correo-prueba') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Proveedor de Web Service</label>
                            <select name="proveedor" class="form-select">
                                <option value="resend">Resend REST API (https://api.resend.com/emails)</option>
                                <option value="mailtrap">Mailtrap Send API (https://sandbox.api.mailtrap.io/api/send)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Correo destinatario</label>
                            <input type="email" name="destinatario" class="form-control" value="{{ auth()->user()?->email }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Asunto</label>
                            <input type="text" name="asunto" class="form-control" value="Reporte Operativo SIGE - Prueba de Integración API" required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Mensaje</label>
                            <textarea name="mensaje" rows="3" class="form-control" required>Prueba real de integración con Web Service externo de correo electrónico desde el Sistema Integral de Gestión Empresarial (SIGE).</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-cloud-arrow-up me-1"></i> Ejecutar Petición HTTP
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('ventasChart');
        if (!ctx) return;

        const labels = @json($metricas['grafica_labels']);
        const valores = @json($metricas['grafica_valores']);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Ventas Completadas (MXN)',
                    data: valores,
                    borderColor: '#2563EB',
                    backgroundColor: 'rgba(37, 99, 235, 0.12)',
                    borderWidth: 3,
                    pointBackgroundColor: '#2563EB',
                    pointRadius: 4,
                    fill: true,
                    tension: 0.35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (value) {
                                return '$' + value.toLocaleString('es-MX');
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endpush

