@extends('layouts.app')

@section('title', 'Editar Producto')
@section('page_title', 'Editar Producto')
@section('page_subtitle', 'Actualizar información comercial y parámetros de inventario')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="sige-card p-4">
                <form method="POST" action="{{ route('productos.update', $producto) }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label">Código SKU <span class="text-danger">*</span></label>
                            <input type="text" name="sku" class="form-control" value="{{ old('sku', $producto->sku) }}" required>
                        </div>

                        <div class="col-12 col-md-8">
                            <label class="form-label">Nombre del Producto <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $producto->nombre) }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Categoría <span class="text-danger">*</span></label>
                            <select name="categoria_id" class="form-select" required>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}" {{ (string) old('categoria_id', $producto->categoria_id) === (string) $cat->id ? 'selected' : '' }}>
                                        {{ $cat->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label">Precio de Compra ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" name="precio_compra" class="form-control" value="{{ old('precio_compra', $producto->precio_compra) }}" required>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label">Precio de Venta ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" name="precio_venta" class="form-control" value="{{ old('precio_venta', $producto->precio_venta) }}" required>
                        </div>

                        <div class="col-6 col-md-4">
                            <label class="form-label">Existencias Actuales</label>
                            <input type="number" min="0" name="existencias" class="form-control" value="{{ old('existencias', $producto->existencias) }}">
                        </div>

                        <div class="col-6 col-md-4">
                            <label class="form-label">Stock Mínimo (Alerta)</label>
                            <input type="number" min="0" name="stock_minimo" class="form-control" value="{{ old('stock_minimo', $producto->stock_minimo) }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" rows="3" class="form-control">{{ old('descripcion', $producto->descripcion) }}</textarea>
                        </div>

                        <div class="col-12">
                            <input type="hidden" name="activo" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="activo" id="activo" value="1" {{ old('activo', $producto->activo) ? 'checked' : '' }}>
                                <label class="form-check-label" for="activo">Producto activo para la venta</label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('productos.index') }}" class="btn btn-light border">Cancelar</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Actualizar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

