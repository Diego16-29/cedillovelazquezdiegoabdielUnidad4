@extends('layouts.guest')

@section('title', 'Iniciar Sesión')

@section('content')
    <div class="mb-4">
        <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold mb-2 px-3 py-1 rounded-pill">Acceso Seguro</span>
        <h1 class="h3 fw-bold text-dark mb-1">Bienvenido a SIGE</h1>
        <p class="text-muted small mb-0">Ingrese sus credenciales corporativas para acceder al panel.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success small py-2">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger small py-2">
            @foreach($errors->all() as $error)
                <div><i class="bi bi-exclamation-circle me-1"></i>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label fw-medium small">Correo electrónico</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" id="email" class="form-control border-start-0" value="{{ old('email') }}" placeholder="usuario@sige.com" required autofocus>
            </div>
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="form-label fw-medium small mb-0">Contraseña</label>
                <a href="{{ route('password.request') }}" class="small text-decoration-none text-primary">¿Olvidó su contraseña?</a>
            </div>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-key"></i></span>
                <input type="password" name="password" id="password" class="form-control border-start-0" placeholder="••••••••" required>
            </div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small text-muted" for="remember">Mantener sesión activa en este equipo</label>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">
            <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar Sesión
        </button>
    </form>

    <div class="mt-4 pt-3 border-top">
        <div class="small fw-semibold text-muted mb-2">Credenciales de Demostración Académica:</div>
        <div class="row g-2">
            <div class="col-sm-6">
                <button type="button" class="btn btn-light border w-100 text-start p-2 small" onclick="document.getElementById('email').value='admin@sige.com'; document.getElementById('password').value='Admin1234*';">
                    <div class="fw-bold text-dark"><i class="bi bi-shield-lock text-primary me-1"></i>Administrador</div>
                    <div class="text-muted" style="font-size: 0.75rem;">admin@sige.com / Admin1234*</div>
                </button>
            </div>
            <div class="col-sm-6">
                <button type="button" class="btn btn-light border w-100 text-start p-2 small" onclick="document.getElementById('email').value='empleado@sige.com'; document.getElementById('password').value='Empleado1234*';">
                    <div class="fw-bold text-dark"><i class="bi bi-person-badge text-success me-1"></i>Empleado</div>
                    <div class="text-muted" style="font-size: 0.75rem;">empleado@sige.com / Empleado1234*</div>
                </button>
            </div>
        </div>
    </div>
@endsection

