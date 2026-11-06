@extends('layouts.app')

@section('title', 'Detalle del Producto')
@section('page_title', $producto->nombre)
@section('page_subtitle', 'Ficha técnica e historial de movimientos de almacén')

@section('content')
    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="sige-card p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge bg-light text-dark border mb-1">{{ $producto->categoria?->nombre }}</span>
                        <h5 class="fw-bold mb-0">{{ $producto->nombre }}</h5>
                        <small class="text-muted">SKU: <code>{{ $producto->sku }}</code></small>
                    </div>
                    <a href="{{ route('productos.edit', $producto) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                </div>

                @if($producto->descripcion)
                    <p class="small text-muted mb-3">{{ $producto->descripcion }}</p>
                @endif

                <hr>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="p-2 rounded bg-light border text-center">
                            <small class="text-muted d-block">Precio Compra</small>
                            <span class="fw-semibold">${{ number_format((float) $producto->precio_compra, 2) }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded bg-light border text-center">
                            <small class="text-muted d-block">Precio Venta</small>
                            <span class="fw-bold text-primary">${{ number_format((float) $producto->precio_venta, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="p-3 rounded-3 border {{ $producto->tieneStockBajo() ? 'bg-danger bg-opacity-10 border-danger' : 'bg-light' }} mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted">Existencias Actuales</div>
                            <div class="fs-4 fw-bold {{ $producto->tieneStockBajo() ? 'text-danger' : 'text-dark' }}">
                                {{ $producto->existencias }} uds.
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="small text-muted">Stock Mínimo</div>
                            <div class="fw-semibold">{{ $producto->stock_minimo }} uds.</div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('productos.index') }}" class="btn btn-light border w-100">
                    <i class="bi bi-arrow-left me-1"></i> Volver al catálogo
                </a>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="sige-card overflow-hidden">
                <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-clock-history text-primary me-1"></i>
                        Kardex / Movimientos de Inventario del Producto
                    </h6>
                    <a href="{{ route('inventario.index', ['producto_id' => $producto->id]) }}" class="btn btn-sm btn-primary">
                        Registrar Movimiento
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-sige">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Tipo</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-center">Anterior &rarr; Nueva</th>
                                <th>Motivo</th>
                                <th>Responsable</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($producto->movimientosInventario as $mov)
                                <tr>
                                    <td class="small text-muted">{{ $mov->fecha?->format('d/m/Y H:i') }}</td>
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
                                    <td class="text-center small text-muted">{{ $mov->existencia_anterior }} &rarr; <strong>{{ $mov->existencia_nueva }}</strong></td>
                                    <td class="small">{{ $mov->motivo }}</td>
                                    <td class="small text-muted">{{ $mov->usuario?->name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Sin movimientos registrados para este producto.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

