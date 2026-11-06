@extends('layouts.app')

@section('title', 'Editar Cliente')
@section('page_title', 'Editar Cliente')
@section('page_subtitle', 'Actualizar datos de contacto y dirección')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="sige-card p-4">
                <form method="POST" action="{{ route('clientes.update', $cliente) }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nombre(s) <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $cliente->nombre) }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Apellidos <span class="text-danger">*</span></label>
                            <input type="text" name="apellidos" class="form-control" value="{{ old('apellidos', $cliente->apellidos) }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $cliente->email) }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Teléfono <span class="text-danger">*</span></label>
                            <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $cliente->telefono) }}" required>
                        </div>

                        <div class="col-12 col-md-8">
                            <label class="form-label">Dirección completa <span class="text-danger">*</span></label>
                            <input type="text" name="direccion" class="form-control" value="{{ old('direccion', $cliente->direccion) }}" required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label">Fecha de registro <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_registro" class="form-control" value="{{ old('fecha_registro', $cliente->fecha_registro?->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-12">
                            <input type="hidden" name="activo" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="activo" id="activo" value="1" {{ old('activo', $cliente->activo) ? 'checked' : '' }}>
                                <label class="form-check-label" for="activo">Cliente activo</label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('clientes.index') }}" class="btn btn-light border">Cancelar</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Actualizar Cliente
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

