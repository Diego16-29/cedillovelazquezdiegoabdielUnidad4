@extends('layouts.guest')

@section('title', 'Recuperar Contraseña')

@section('content')
    <div class="mb-4">
        <a href="{{ route('login') }}" class="small text-decoration-none text-muted d-inline-flex align-items-center gap-1 mb-2">
            <i class="bi bi-arrow-left"></i> Volver al inicio de sesión
        </a>
        <h1 class="h4 fw-bold text-dark mb-1">Recuperación de Contraseña</h1>
        <p class="text-muted small mb-0">Ingrese su correo corporativo para generar un enlace de restablecimiento y despachar la notificación mediante nuestro Web Service de correo.</p>
    </div>

    @if(session('status'))
        <div class="alert alert-success small">
            <div class="fw-bold mb-1"><i class="bi bi-check-circle-fill me-1"></i>{{ session('status') }}</div>
            @if(session('reset_link_demo'))
                <div class="mt-2 pt-2 border-top">
                    <span class="d-block text-muted mb-1">Enlace directo generado (para pruebas locales inmediatas):</span>
                    <a href="{{ session('reset_link_demo') }}" class="btn btn-sm btn-outline-success">Abrir formulario de cambio de contraseña</a>
                </div>
            @endif
        </div>
    @endif

    @if(session('mail_service_response'))
        @php($mailRes = session('mail_service_response'))
        <div class="alert alert-info small">
            <div class="fw-bold"><i class="bi bi-cloud-check me-1"></i>Respuesta del Web Service Externo ({{ $mailRes['provider'] }}):</div>
            <div>Endpoint: <code>{{ $mailRes['endpoint'] }}</code> | Código HTTP: <strong>{{ $mailRes['status_code'] ?? 'N/A' }}</strong></div>
            <div>{{ $mailRes['message'] }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger small py-2">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-4">
            <label for="email" class="form-label fw-medium small">Correo electrónico registrado</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" placeholder="admin@sige.com" required autofocus>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-send me-1"></i> Enviar enlace de recuperación
        </button>
    </form>
@endsection

