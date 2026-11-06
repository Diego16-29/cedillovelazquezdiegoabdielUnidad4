@extends('layouts.app')

@section('title', 'Catálogo de Productos')
@section('page_title', 'Catálogo de Productos')
@section('page_subtitle', 'Administración de productos, precios, categorías y existencias')

@section('content')
    <div class="sige-card p-3 mb-4">
        <div class="row g-3 align-items-center justify-content-between">
            <div class="col-12 col-xl-8">
                <form method="GET" action="{{ route('productos.index') }}" class="row g-2">
                    <div class="col-12 col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre o SKU..." value="{{ $buscar }}">
                        </div>
                    </div>
                    <div class="col-7 col-md-4">
                        <select name="categoria_id" class="form-select">
                            <option value="">Todas las categorías</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id }}" {{ (string) $categoriaId === (string) $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-5 col-md-3 d-flex gap-1">
                        <button type="submit" class="btn btn-light border w-100">Filtrar</button>
                        @if($buscar || $categoriaId || $soloStockBajo)
                            <a href="{{ route('productos.index') }}" class="btn btn-light border" title="Limpiar"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </form>
            </div>
            <div class="col-12 col-xl-auto d-flex flex-wrap gap-2 justify-content-xl-end">
                <button type="button" class="btn btn-light border" data-bs-toggle="modal" data-bs-target="#modalNuevaCategoria">
                    <i class="bi bi-tags me-1"></i> Nueva Categoría
                </button>
                <a href="{{ route('productos.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Nuevo Producto
                </a>
            </div>
        </div>
    </div>

    <div class="sige-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-sige">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th class="text-end">P. Compra</th>
                        <th class="text-end">P. Venta</th>
                        <th class="text-center">Existencias</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $prod)
                        <tr>
                            <td><code>{{ $prod->sku }}</code></td>
                            <td>
                                <a href="{{ route('productos.show', $prod) }}" class="fw-semibold text-dark text-decoration-none">
                                    {{ $prod->nombre }}
                                </a>
                                @if(! $prod->activo)
                                    <span class="badge badge-soft-danger ms-1">Inactivo</span>
                                @endif
                                @if($prod->descripcion)
                                    <div class="small text-muted text-truncate" style="max-width: 280px;">{{ $prod->descripcion }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $prod->categoria?->nombre ?? 'General' }}</span>
                            </td>
                            <td class="text-end text-muted">${{ number_format((float) $prod->precio_compra, 2) }}</td>
                            <td class="text-end fw-bold">${{ number_format((float) $prod->precio_venta, 2) }}</td>
                            <td class="text-center">
                                @if($prod->tieneStockBajo())
                                    <span class="badge badge-soft-danger rounded-pill px-2" title="Stock mínimo: {{ $prod->stock_minimo }}">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $prod->existencias }}
                                    </span>
                                @else
                                    <span class="badge badge-soft-success rounded-pill px-2">{{ $prod->existencias }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('productos.show', $prod) }}" class="btn btn-sm btn-light border" title="Consultar detalles">
                                        <i class="bi bi-eye text-dark"></i>
                                    </a>
                                    <a href="{{ route('productos.edit', $prod) }}" class="btn btn-sm btn-light border" title="Editar">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-light border"
                                            data-bs-toggle="modal"
                                            data-bs-target="#confirmDeleteModal"
                                            data-action="{{ route('productos.destroy', $prod) }}"
                                            data-name="{{ $prod->nombre }} ({{ $prod->sku }})"
                                            title="Eliminar">
                                        <i class="bi bi-trash3 text-danger"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No se encontraron productos con los filtros seleccionados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($productos->hasPages())
            <div class="p-3 border-top">
                {{ $productos->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Nueva Categoría -->
    <div class="modal fade" id="modalNuevaCategoria" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Registrar Nueva Categoría</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <form method="POST" action="{{ route('categorias.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nombre de la categoría <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" required placeholder="Ej. Audio y Videoconferencia">
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" rows="2" class="form-control" placeholder="Descripción breve de la línea de productos"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Categoría</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

