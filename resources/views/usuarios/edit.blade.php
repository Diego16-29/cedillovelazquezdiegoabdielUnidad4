@extends('layouts.app')

@section('title', 'Editar Usuario')
@section('page_title', 'Editar Usuario')
@section('page_subtitle', 'Actualizar información y privilegios de cuenta')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="sige-card p-4">
                <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nombre completo <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $usuario->name) }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $usuario->email) }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $usuario->telefono) }}">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Rol del Sistema <span class="text-danger">*</span></label>
                            <select name="role_id" class="form-select" required>
                                @foreach($roles as $rol)
                                    <option value="{{ $rol->id }}" {{ (string) old('role_id', $usuario->role_id) === (string) $rol->id ? 'selected' : '' }}>
                                        {{ $rol->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Nueva Contraseña <small class="text-muted">(opcional)</small></label>
                            <input type="password" name="password" class="form-control" minlength="8" placeholder="Dejar en blanco para conservar actual">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Confirmar Nueva Contraseña</label>
                            <input type="password" name="password_confirmation" class="form-control" minlength="8">
                        </div>

                        <div class="col-12">
                            <input type="hidden" name="activo" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="activo" id="activo" value="1" {{ old('activo', $usuario->activo) ? 'checked' : '' }}>
                                <label class="form-check-label" for="activo">Cuenta habilitada para iniciar sesión</label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('usuarios.index') }}" class="btn btn-light border">Cancelar</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Actualizar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

