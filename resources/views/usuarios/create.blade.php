@extends('layouts.app')

@section('title', 'Registrar Usuario')
@section('page_title', 'Registrar Nuevo Usuario')
@section('page_subtitle', 'Alta de personal autorizada por el administrador')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="sige-card p-4">
                <form method="POST" action="{{ route('usuarios.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nombre completo <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}" placeholder="5512345678">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Rol del Sistema <span class="text-danger">*</span></label>
                            <select name="role_id" class="form-select" required>
                                <option value="">Seleccione un rol...</option>
                                @foreach($roles as $rol)
                                    <option value="{{ $rol->id }}" {{ (string) old('role_id') === (string) $rol->id ? 'selected' : '' }}>
                                        {{ $rol->nombre }} — {{ $rol->descripcion }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Contraseña <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" required minlength="8">
                            <small class="text-muted">Mínimo 8 caracteres; se almacenará mediante hash Bcrypt.</small>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Confirmar Contraseña <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="activo" id="activo" value="1" checked>
                                <label class="form-check-label" for="activo">Cuenta activa desde su creación</label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('usuarios.index') }}" class="btn btn-light border">Cancelar</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Guardar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

