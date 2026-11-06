@extends('layouts.app')

@section('title', 'Registrar Cliente')
@section('page_title', 'Registrar Nuevo Cliente')
@section('page_subtitle', 'Alta de cliente en el directorio empresarial')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="sige-card p-4">
                <form method="POST" action="{{ route('clientes.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nombre(s) <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Apellidos <span class="text-danger">*</span></label>
                            <input type="text" name="apellidos" class="form-control" value="{{ old('apellidos') }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Teléfono <span class="text-danger">*</span></label>
                            <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}" required>
                        </div>

                        <div class="col-12 col-md-8">
                            <label class="form-label">Dirección completa <span class="text-danger">*</span></label>
                            <input type="text" name="direccion" class="form-control" value="{{ old('direccion') }}" required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label">Fecha de registro <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_registro" class="form-control" value="{{ old('fecha_registro', now()->toDateString()) }}" required>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('clientes.index') }}" class="btn btn-light border">Cancelar</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Guardar Cliente
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

