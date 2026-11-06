@extends('layouts.app')

@section('title', 'Control de Inventario')
@section('page_title', 'Control de Inventario y Kardex')
@section('page_subtitle', 'Registro de entradas, salidas, ajustes físicos y alertas de stock mínimo')

@section('content')
    @if($alertasBajoStock->isNotEmpty())
        <div class="sige-card p-3 mb-4 border-danger border-opacity-50" style="background-color: #FFF5F5;">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                <div class="d-flex align-items-center gap-2 text-danger fw-bold">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <span>Alertas Activas de Inventario Bajo ({{ $alertasBajoStock->count() }} productos requieren reposición)</span>
                </div>
            </div>
            <div class="row g-2">
                @foreach($alertasBajoStock as $alertaProd)
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="bg-white p-2 px-3 rounded border d-flex justify-content-between align-items-center">
                            <div class="text-truncate me-2">
                                <div class="fw-semibold small text-dark text-truncate">{{ $alertaProd->nombre }}</div>
                                <small class="text-muted"><code>{{ $alertaProd->sku }}</code> &bull; Mín: {{ $alertaProd->stock_minimo }}</small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge badge-soft-danger">{{ $alertaProd->existencias }} uds</span>
                                <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2"
                                        onclick="document.getElementById('selectProductoMov').value='{{ $alertaProd->id }}'; document.getElementById('selectTipoMov').value='entrada'; document.getElementById('inputCantidadMov').focus();">
                                    + Surtir
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="row g-4">
        <!-- Formulario para Registrar Movimiento -->
        <div class="col-12 col-xl-4">
            <div class="sige-card p-4">
                <h5 class="fw-bold mb-1 text-dark">
                    <i class="bi bi-box-arrow-in-down text-primary me-1"></i>
                    Registrar Movimiento
                </h5>
                <p class="text-muted small mb-3">Afectación transaccional de existencias en almacén.</p>

                <form method="POST" action="{{ route('inventario.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Producto <span class="text-danger">*</span></label>
                        <select name="producto_id" id="selectProductoMov" class="form-select" required>
                            <option value="">Seleccione un producto...</option>
                            @foreach($productos as $prod)
                                <option value="{{ $prod->id }}" {{ (string) old('producto_id', $productoId) === (string) $prod->id ? 'selected' : '' }}>
                                    [{{ $prod->sku }}] {{ $prod->nombre }} (Actual: {{ $prod->existencias }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipo de Movimiento <span class="text-danger">*</span></label>
                        <select name="tipo_movimiento" id="selectTipoMov" class="form-select" required>
                            <option value="entrada" {{ old('tipo_movimiento') === 'entrada' ? 'selected' : '' }}>Entrada (+ Suma existencias)</option>
                            <option value="salida" {{ old('tipo_movimiento') === 'salida' ? 'selected' : '' }}>Salida (- Descuenta existencias)</option>
                            <option value="ajuste" {{ old('tipo_movimiento') === 'ajuste' ? 'selected' : '' }}>Ajuste Físico (= Establece existencia exacta)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" id="labelCantidadMov">Cantidad de Unidades <span class="text-danger">*</span></label>
                        <input type="number" min="0" name="cantidad" id="inputCantidadMov" class="form-control" value="{{ old('cantidad', 1) }}" required>
                        <small class="text-muted" id="helpCantidadMov">En entradas y salidas ingrese las unidades a sumar o restar. En ajuste ingrese el conteo físico final.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Motivo / Referencia Documental <span class="text-danger">*</span></label>
                        <input type="text" name="motivo" class="form-control" value="{{ old('motivo') }}" placeholder="Ej. Recepción factura proveedor #402" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check2-circle me-1"></i> Aplicar Movimiento en Inventario
                    </button>
                </form>
            </div>
        </div>

        <!-- Historial de Movimientos -->
        <div class="col-12 col-xl-8">
            <div class="sige-card overflow-hidden">
                <div class="p-3 px-4 border-bottom">
                    <div class="row g-2 align-items-center justify-content-between">
                        <div class="col-12 col-md-4">
                            <h6 class="fw-bold mb-0 text-dark">Historial de Movimientos</h6>
                        </div>
                        <div class="col-12 col-md-8">
                            <form method="GET" action="{{ route('inventario.index') }}" class="row g-2 justify-content-md-end">
                                <div class="col-6 col-sm-5">
                                    <select name="producto_id" class="form-select form-select-sm">
                                        <option value="">Todos los productos</option>
                                        @foreach($productos as $prod)
                                            <option value="{{ $prod->id }}" {{ (string) $productoId === (string) $prod->id ? 'selected' : '' }}>
                                                {{ $prod->sku }} - {{ $prod->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-4 col-sm-4">
                                    <select name="tipo" class="form-select form-select-sm">
                                        <option value="">Todos los tipos</option>
                                        <option value="entrada" {{ $tipo === 'entrada' ? 'selected' : '' }}>Entradas</option>
                                        <option value="salida" {{ $tipo === 'salida' ? 'selected' : '' }}>Salidas</option>
                                        <option value="ajuste" {{ $tipo === 'ajuste' ? 'selected' : '' }}>Ajustes</option>
                                    </select>
                                </div>
                                <div class="col-2 col-sm-3 d-flex gap-1">
                                    <button type="submit" class="btn btn-sm btn-light border w-100">Filtrar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sige">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Producto</th>
                                <th>Tipo</th>
                                <th class="text-center">Cant.</th>
                                <th class="text-center">Saldo</th>
                                <th>Motivo</th>
                                <th>Responsable</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($movimientos as $mov)
                                <tr>
                                    <td class="small text-muted text-nowrap">{{ $mov->fecha?->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <div class="fw-semibold small text-dark">{{ $mov->producto?->nombre }}</div>
                                        <small class="text-muted"><code>{{ $mov->producto?->sku }}</code></small>
                                    </td>
                                    <td>
                                        @if($mov->tipo_movimiento === 'entrada')
                                            <span class="badge badge-soft-success rounded-pill">+ Entrada</span>
                                        @elseif($mov->tipo_movimiento === 'salida')
                                            <span class="badge badge-soft-danger rounded-pill">- Salida</span>
                                        @else
                                            <span class="badge badge-soft-warning rounded-pill">= Ajuste</span>
                                        @endif
                                    </td>
                                    <td class="text-center fw-bold">{{ $mov->cantidad }}</td>
                                    <td class="text-center small text-nowrap">
                                        <span class="text-muted">{{ $mov->existencia_anterior }}</span>
                                        <i class="bi bi-arrow-right mx-1 text-secondary"></i>
                                        <strong class="text-dark">{{ $mov->existencia_nueva }}</strong>
                                    </td>
                                    <td class="small text-muted">{{ $mov->motivo }}</td>
                                    <td class="small">{{ $mov->usuario?->name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No existen movimientos registrados con los filtros actuales.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($movimientos->hasPages())
                    <div class="p-3 border-top">
                        {{ $movimientos->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

