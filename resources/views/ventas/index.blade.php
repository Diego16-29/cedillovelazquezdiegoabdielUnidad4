@extends('layouts.app')

@section('title', 'Ventas')
@section('page_title', 'Historial de Ventas')
@section('page_subtitle', 'Consulta de operaciones comerciales, folios y comprobantes')

@section('content')
    <div class="sige-card p-3 mb-4">
        <div class="row g-3 align-items-center justify-content-between">
            <div class="col-12 col-lg-8">
                <form method="GET" action="{{ route('ventas.index') }}" class="row g-2">
                    <div class="col-12 col-sm-6">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" name="buscar" class="form-control" placeholder="Buscar por folio o cliente..." value="{{ $buscar }}">
                        </div>
                    </div>
                    <div class="col-7 col-sm-4">
                        <select name="metodo_pago" class="form-select">
                            <option value="">Todos los métodos de pago</option>
                            <option value="efectivo" {{ $metodoPago === 'efectivo' ? 'selected' : '' }}>Efectivo</option>
                            <option value="tarjeta" {{ $metodoPago === 'tarjeta' ? 'selected' : '' }}>Tarjeta</option>
                            <option value="transferencia" {{ $metodoPago === 'transferencia' ? 'selected' : '' }}>Transferencia</option>
                        </select>
                    </div>
                    <div class="col-5 col-sm-2">
                        <button type="submit" class="btn btn-light border w-100">Filtrar</button>
                    </div>
                </form>
            </div>
            <div class="col-12 col-lg-auto text-lg-end">
                <a href="{{ route('ventas.create') }}" class="btn btn-primary">
                    <i class="bi bi-cart-plus-fill me-1"></i> Registrar Nueva Venta
                </a>
            </div>
        </div>
    </div>

    <div class="sige-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-sige">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Fecha y Hora</th>
                        <th>Cliente</th>
                        <th>Vendedor</th>
                        <th>Método Pago</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">IVA</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventas as $venta)
                        <tr>
                            <td>
                                <a href="{{ route('ventas.show', $venta) }}" class="fw-bold text-primary text-decoration-none">
                                    {{ $venta->folio }}
                                </a>
                            </td>
                            <td class="small text-muted">{{ $venta->fecha_venta?->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="fw-medium">{{ $venta->cliente?->nombre_completo }}</div>
                                <small class="text-muted">{{ $venta->cliente?->email }}</small>
                            </td>
                            <td class="small">{{ $venta->usuario?->name }}</td>
                            <td>
                                <span class="badge bg-light text-dark border text-capitalize">{{ $venta->metodo_pago }}</span>
                            </td>
                            <td class="text-end text-muted">${{ number_format((float) $venta->subtotal, 2) }}</td>
                            <td class="text-end text-muted">${{ number_format((float) $venta->impuestos, 2) }}</td>
                            <td class="text-end fw-bold text-dark">${{ number_format((float) $venta->total, 2) }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('ventas.show', $venta) }}" class="btn btn-sm btn-light border" title="Ver detalle">
                                        <i class="bi bi-eye text-primary"></i>
                                    </a>
                                    <a href="{{ route('ventas.pdf', $venta) }}" class="btn btn-sm btn-light border" title="Descargar PDF">
                                        <i class="bi bi-file-earmark-pdf text-danger"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">No se encontraron ventas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($ventas->hasPages())
            <div class="p-3 border-top">
                {{ $ventas->links() }}
            </div>
        @endif
    </div>
@endsection

