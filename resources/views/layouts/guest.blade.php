<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Acceso') | SIGE - Sistema Integral de Gestión Empresarial</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #F5F6FA;
            color: #1E293B;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-wrapper {
            width: 100%;
            max-width: 980px;
            background: #FFFFFF;
            border-radius: 1.25rem;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            border: 1px solid #E2E8F0;
        }
        .auth-banner {
            background: linear-gradient(150deg, #172033 0%, #1E293B 55%, #2563EB 100%);
            color: #FFFFFF;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .btn-primary {
            background-color: #2563EB;
            border-color: #2563EB;
            font-weight: 600;
            padding: 0.65rem 1.25rem;
            border-radius: 0.6rem;
        }
        .btn-primary:hover {
            background-color: #1D4ED8;
            border-color: #1D4ED8;
        }
        .form-control {
            padding: 0.65rem 0.9rem;
            border-radius: 0.6rem;
            border-color: #CBD5E1;
        }
        .form-control:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
    </style>
</head>
<body class="p-3 p-md-4">
    <div class="auth-wrapper">
        <div class="row g-0">
            <div class="col-lg-5 d-none d-lg-flex auth-banner">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-3 bg-primary d-flex align-items-center justify-content-center text-white shadow" style="width: 44px; height: 44px;">
                            <i class="bi bi-layers-half fs-4"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-4 lh-1">SIGE</div>
                            <small class="text-white-50">Gestión Empresarial</small>
                        </div>
                    </div>
                    <h2 class="h4 fw-bold mb-3">Centralice la operación de su empresa en tiempo real.</h2>
                    <p class="text-white-50 small mb-4">
                        Control integral de clientes, catálogo de productos, movimientos de inventario, punto de venta transaccional y analítica ejecutiva conectada a MySQL.
                    </p>
                </div>

                <div class="border-top border-light border-opacity-10 pt-3 small text-white-50">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-shield-check text-info"></i>
                        <span>Arquitectura MVC + Service & Repository Pattern</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-lock-fill text-info"></i>
                        <span>Seguridad CSRF, Sanctum API y Control de Roles</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 p-4 p-sm-5">
                @yield('content')
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

