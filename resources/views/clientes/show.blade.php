@extends('layouts.app')

@section('title', 'Detalle del Cliente')
@section('page_title', $cliente->nombre_completo)
@section('page_subtitle', 'Ficha detallada e historial de compras del cliente')

@section('content')
    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="sige-card p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge {{ $cliente->activo ? 'badge-soft-success' : 'badge-soft-danger' }} rounded-pill mb-2">
                            {{ $cliente->activo ? 'Cliente Activo' : 'Inactivo' }}
                        </span>
                        <h5 class="fw-bold mb-0">{{ $cliente->nombre_completo }}</h5>
                    </div>
                    <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil-square me-1"></i> Editar
                    </a>
                </div>

                <hr>

                <div class="mb-3">
                    <small class="text-muted d-block">Correo electrónico</small>
                    <div class="fw-medium">{{ $cliente->email }}</div>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block">Teléfono</small>
                    <div class="fw-medium">{{ $cliente->telefono }}</div>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block">Dirección</small>
                    <div class="fw-medium">{{ $cliente->direccion }}</div>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block">Fecha de Registro</small>
                    <div class="fw-medium">{{ $cliente->fecha_registro?->format('d/m/Y') }}</div>
                </div>

                <div class="p-3 bg-light rounded-3 border mt-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small text-muted">Total de compras:</span>
                        <span class="fw-bold">{{ $cliente->ventas->count() }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="small text-muted">Monto acumulado:</span>
                        <span class="fw-bold text-primary">${{ number_format((float) $cliente->ventas->sum('total'), 2) }}</span>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('clientes.index') }}" class="btn btn-light border w-100">
                        <i class="bi bi-arrow-left me-1"></i> Volver al listado
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="sige-card overflow-hidden">
                <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-receipt-cutoff text-primary me-1"></i>
                        Historial de Compras del Cliente
                    </h6>
                    <a href="{{ route('ventas.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg me-1"></i> Registrar Venta
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-sige">
                        <thead>
                            <tr>
                                <th>Folio</th>
                                <th>Fecha</th>
                                <th>Método Pago</th>
                                <th>Atendió</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Detalle</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cliente->ventas as $venta)
                                <tr>
                                    <td class="fw-semibold text-primary">{{ $venta->folio }}</td>
                                    <td class="small text-muted">{{ $venta->fecha_venta?->format('d/m/Y H:i') }}</td>
                                    <td><span class="badge bg-light text-dark border text-capitalize">{{ $venta->metodo_pago }}</span></td>
                                    <td class="small">{{ $venta->usuario?->name }}</td>
                                    <td class="text-end fw-bold">${{ number_format((float) $venta->total, 2) }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('ventas.show', $venta) }}" class="btn btn-sm btn-light border">
                                            <i class="bi bi-eye"></i> Ver
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Este cliente aún no registra compras.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

