@extends('layouts.app')

@section('title', 'Detalle de Venta ' . $venta->folio)
@section('page_title', 'Comprobante de Venta ' . $venta->folio)
@section('page_subtitle', 'Detalle de transacción comercial y desglose de productos')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="sige-card p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start border-bottom pb-3 mb-4 gap-3">
                    <div>
                        <span class="badge badge-soft-success rounded-pill mb-2 text-uppercase">{{ $venta->estado }}</span>
                        <h4 class="fw-bold mb-0 text-dark">Folio: {{ $venta->folio }}</h4>
                        <small class="text-muted">Fecha de emisión: {{ $venta->fecha_venta?->format('d/m/Y H:i:s') }}</small>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('ventas.pdf', $venta) }}" class="btn btn-outline-danger">
                            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Descargar PDF
                        </a>
                        <a href="{{ route('ventas.index') }}" class="btn btn-light border">
                            <i class="bi bi-arrow-left me-1"></i> Volver
                        </a>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-12 col-md-6">
                        <div class="p-3 bg-light rounded-3 border h-100">
                            <small class="text-muted text-uppercase fw-semibold d-block mb-1">Cliente Facturado</small>
                            <div class="fw-bold text-dark">{{ $venta->cliente?->nombre_completo }}</div>
                            <div class="small text-muted">{{ $venta->cliente?->email }} &bull; {{ $venta->cliente?->telefono }}</div>
                            <div class="small text-muted mt-1">{{ $venta->cliente?->direccion }}</div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="p-3 bg-light rounded-3 border h-100">
                            <small class="text-muted text-uppercase fw-semibold d-block mb-1">Información Operativa</small>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">Ejecutivo de Venta:</span>
                                <span class="fw-semibold">{{ $venta->usuario?->name }}</span>
                            </div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">Método de Pago:</span>
                                <span class="badge bg-white text-dark border text-capitalize">{{ $venta->metodo_pago }}</span>
                            </div>
                            @if($venta->notas)
                                <div class="small text-muted mt-2">
                                    <strong>Notas:</strong> {{ $venta->notas }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-sige border">
                        <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Descripción del Producto</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-end">Precio Unitario</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($venta->detalles as $detalle)
                                <tr>
                                    <td><code>{{ $detalle->producto?->sku }}</code></td>
                                    <td class="fw-medium">{{ $detalle->producto?->nombre }}</td>
                                    <td class="text-center">{{ $detalle->cantidad }}</td>
                                    <td class="text-end">${{ number_format((float) $detalle->precio_unitario, 2) }}</td>
                                    <td class="text-end fw-bold">${{ number_format((float) $detalle->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="row justify-content-end">
                    <div class="col-12 col-md-5">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal:</span>
                                <span class="fw-semibold">${{ number_format((float) $venta->subtotal, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Impuestos (IVA):</span>
                                <span class="fw-semibold">${{ number_format((float) $venta->impuestos, 2) }}</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-dark fs-5">Total Pagado:</span>
                                <span class="fw-bold text-primary fs-4">${{ number_format((float) $venta->total, 2) }} MXN</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

