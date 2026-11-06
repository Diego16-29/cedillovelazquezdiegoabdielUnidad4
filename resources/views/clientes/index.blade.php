@extends('layouts.app')

@section('title', 'Clientes')
@section('page_title', 'Directorio de Clientes')
@section('page_subtitle', 'Gestión de cartera de clientes e historial de compras')

@section('content')
    <div class="sige-card p-3 mb-4">
        <div class="row g-3 align-items-center justify-content-between">
            <div class="col-12 col-md-7">
                <form method="GET" action="{{ route('clientes.index') }}" class="d-flex gap-2">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre, apellidos, correo o teléfono..." value="{{ $buscar }}">
                    </div>
                    <button type="submit" class="btn btn-light border">Buscar</button>
                    @if($buscar)
                        <a href="{{ route('clientes.index') }}" class="btn btn-light border" title="Limpiar filtro"><i class="bi bi-x-lg"></i></a>
                    @endif
                </form>
            </div>
            <div class="col-12 col-md-auto text-md-end">
                <a href="{{ route('clientes.create') }}" class="btn btn-primary">
                    <i class="bi bi-person-plus-fill me-1"></i> Registrar Cliente
                </a>
            </div>
        </div>
    </div>

    <div class="sige-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-sige">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Contacto</th>
                        <th>Dirección</th>
                        <th>Fecha Registro</th>
                        <th class="text-center">Compras</th>
                        <th class="text-end">Total Facturado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clientes as $cliente)
                        <tr>
                            <td class="text-muted">#{{ $cliente->id }}</td>
                            <td>
                                <a href="{{ route('clientes.show', $cliente) }}" class="fw-semibold text-dark text-decoration-none">
                                    {{ $cliente->nombre_completo }}
                                </a>
                                @if(! $cliente->activo)
                                    <span class="badge badge-soft-danger ms-1">Inactivo</span>
                                @endif
                            </td>
                            <td>
                                <div class="small">{{ $cliente->email }}</div>
                                <small class="text-muted"><i class="bi bi-telephone me-1"></i>{{ $cliente->telefono }}</small>
                            </td>
                            <td class="small text-muted" style="max-width: 240px;">
                                <div class="text-truncate" title="{{ $cliente->direccion }}">{{ $cliente->direccion }}</div>
                            </td>
                            <td class="small text-muted">{{ $cliente->fecha_registro?->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <span class="badge badge-soft-primary rounded-pill px-2">{{ $cliente->ventas_count ?? 0 }}</span>
                            </td>
                            <td class="text-end fw-semibold">${{ number_format((float) ($cliente->ventas_sum_total ?? 0), 2) }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-sm btn-light border" title="Ver detalles e historial">
                                        <i class="bi bi-eye text-dark"></i>
                                    </a>
                                    <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-sm btn-light border" title="Editar">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-light border"
                                            data-bs-toggle="modal"
                                            data-bs-target="#confirmDeleteModal"
                                            data-action="{{ route('clientes.destroy', $cliente) }}"
                                            data-name="{{ $cliente->nombre_completo }}"
                                            title="Eliminar">
                                        <i class="bi bi-trash3 text-danger"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No se encontraron clientes registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($clientes->hasPages())
            <div class="p-3 border-top">
                {{ $clientes->links() }}
            </div>
        @endif
    </div>
@endsection

