@extends('layouts.app')

@section('title', 'Gestión de Usuarios')
@section('page_title', 'Gestión de Usuarios y Roles')
@section('page_subtitle', 'Administración de cuentas de acceso y asignación de privilegios')

@section('content')
    <div class="sige-card p-3 mb-4">
        <div class="row g-3 align-items-center justify-content-between">
            <div class="col-12 col-md-8">
                <form method="GET" action="{{ route('usuarios.index') }}" class="row g-2">
                    <div class="col-12 col-sm-6">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre o correo..." value="{{ $buscar }}">
                        </div>
                    </div>
                    <div class="col-8 col-sm-4">
                        <select name="role_id" class="form-select">
                            <option value="">Todos los roles</option>
                            @foreach($roles as $rol)
                                <option value="{{ $rol->id }}" {{ (string) $roleId === (string) $rol->id ? 'selected' : '' }}>
                                    {{ $rol->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-4 col-sm-2">
                        <button type="submit" class="btn btn-light border w-100">Filtrar</button>
                    </div>
                </form>
            </div>
            <div class="col-12 col-md-auto text-md-end">
                <a href="{{ route('usuarios.create') }}" class="btn btn-primary">
                    <i class="bi bi-person-plus-fill me-1"></i> Nuevo Usuario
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
                        <th>Usuario</th>
                        <th>Teléfono</th>
                        <th>Rol Asignado</th>
                        <th>Estado</th>
                        <th>Fecha Alta</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usr)
                        <tr>
                            <td class="text-muted">#{{ $usr->id }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $usr->name }}</div>
                                <small class="text-muted">{{ $usr->email }}</small>
                            </td>
                            <td>{{ $usr->telefono ?? '—' }}</td>
                            <td>
                                <span class="badge {{ $usr->esAdministrador() ? 'badge-soft-primary' : 'bg-light text-dark border' }} rounded-pill px-3 py-1">
                                    {{ $usr->role?->nombre ?? 'Sin rol' }}
                                </span>
                            </td>
                            <td>
                                @if($usr->activo)
                                    <span class="badge badge-soft-success rounded-pill px-2">Activo</span>
                                @else
                                    <span class="badge badge-soft-danger rounded-pill px-2">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $usr->created_at?->format('d/m/Y') }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('usuarios.edit', $usr) }}" class="btn btn-sm btn-light border" title="Editar">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </a>

                                    @if($usr->id !== auth()->id())
                                        <form method="POST" action="{{ route('usuarios.toggle-activo', $usr) }}" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-light border" title="{{ $usr->activo ? 'Desactivar cuenta' : 'Activar cuenta' }}">
                                                <i class="bi {{ $usr->activo ? 'bi-toggle-on text-success' : 'bi-toggle-off text-secondary' }} fs-6"></i>
                                            </button>
                                        </form>

                                        <button type="button" class="btn btn-sm btn-light border"
                                                data-bs-toggle="modal"
                                                data-bs-target="#confirmDeleteModal"
                                                data-action="{{ route('usuarios.destroy', $usr) }}"
                                                data-name="{{ $usr->name }}"
                                                title="Eliminar">
                                            <i class="bi bi-trash3 text-danger"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No se encontraron usuarios registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($usuarios->hasPages())
            <div class="p-3 border-top">
                {{ $usuarios->links() }}
            </div>
        @endif
    </div>
@endsection

