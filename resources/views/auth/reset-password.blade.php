@extends('layouts.guest')

@section('title', 'Nueva Contraseña')

@section('content')
    <div class="mb-4">
        <h1 class="h4 fw-bold text-dark mb-1">Establecer Nueva Contraseña</h1>
        <p class="text-muted small mb-0">Ingrese su nueva contraseña segura de al menos 8 caracteres.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger small py-2">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label for="email" class="form-label fw-medium small">Correo electrónico</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $email) }}" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-medium small">Nueva contraseña</label>
            <input type="password" name="password" id="password" class="form-control" required minlength="8">
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-medium small">Confirmar nueva contraseña</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required minlength="8">
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-check2-circle me-1"></i> Actualizar Contraseña
        </button>
    </form>
@endsection

