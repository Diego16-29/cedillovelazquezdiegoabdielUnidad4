<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Administrativo') | SIGE - Sistema Integral de Gestión Empresarial</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --sige-bg: #F5F6FA;
            --sige-sidebar: #172033;
            --sige-sidebar-hover: #1E293B;
            --sige-primary: #2563EB;
            --sige-primary-hover: #1D4ED8;
            --sige-white: #FFFFFF;
            --sige-text: #1E293B;
            --sige-muted: #64748B;
            --sige-border: #E2E8F0;
            --sige-success: #10B981;
            --sige-danger: #EF4444;
            --sige-warning: #F59E0B;
            --sidebar-width: 265px;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--sige-bg);
            color: var(--sige-text);
            overflow-x: hidden;
            margin: 0;
        }

        /* Sidebar Fijo */
        .sige-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background-color: var(--sige-sidebar);
            color: #F8FAFC;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease-in-out;
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.12);
        }

        .sige-brand {
            padding: 1.35rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 0.85rem;
            text-decoration: none;
            color: var(--sige-white);
        }

        .sige-brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563EB 0%, #3B82F6 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: var(--sige-white);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }

        .sige-nav {
            padding: 1.25rem 0.85rem;
            flex: 1;
            overflow-y: auto;
        }

        .sige-nav-section {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94A3B8;
            font-weight: 600;
            padding: 0.75rem 0.85rem 0.4rem;
        }

        .sige-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 0.95rem;
            color: #CBD5E1;
            text-decoration: none;
            border-radius: 0.6rem;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 0.25rem;
            transition: all 0.2s ease;
        }

        .sige-nav-link i {
            font-size: 1.1rem;
            width: 22px;
            text-align: center;
        }

        .sige-nav-link:hover {
            background-color: rgba(255, 255, 255, 0.07);
            color: var(--sige-white);
            transform: translateX(2px);
        }

        .sige-nav-link.active {
            background-color: var(--sige-primary);
            color: var(--sige-white);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }

        .sige-sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            background-color: rgba(0, 0, 0, 0.15);
        }

        /* Main Wrapper */
        .sige-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease-in-out;
        }

        /* Topbar */
        .sige-topbar {
            background-color: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--sige-border);
            height: 70px;
            padding: 0 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .sige-content {
            padding: 1.75rem;
            flex: 1;
        }

        /* Cards & UI Elements */
        .sige-card {
            background-color: var(--sige-white);
            border: 1px solid var(--sige-border);
            border-radius: 0.95rem;
            box-shadow: 0 4px 16px -4px rgba(15, 23, 42, 0.05);
            transition: box-shadow 0.22s ease, transform 0.22s ease;
        }

        .sige-stat-card {
            position: relative;
            overflow: hidden;
        }

        .sige-stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #2563EB 0%, #60A5FA 100%);
        }

        .sige-stat-card:hover {
            box-shadow: 0 14px 28px -6px rgba(15, 23, 42, 0.1);
            transform: translateY(-3px);
        }

        .sige-hero-banner {
            background: linear-gradient(135deg, #172033 0%, #1E293B 58%, #2563EB 100%);
            border-radius: 1rem;
            color: #FFFFFF;
            box-shadow: 0 12px 28px -8px rgba(23, 32, 51, 0.35);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }

        /* Buttons */
        .btn-primary {
            background-color: var(--sige-primary);
            border-color: var(--sige-primary);
            font-weight: 500;
            padding: 0.52rem 1.1rem;
            border-radius: 0.55rem;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background-color: var(--sige-primary-hover);
            border-color: var(--sige-primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        /* Modern Tables */
        .table-sige {
            margin-bottom: 0;
        }

        .table-sige thead th {
            background-color: #F8FAFC;
            color: var(--sige-muted);
            font-weight: 600;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--sige-border);
            padding: 0.9rem 1rem;
        }

        .table-sige tbody td {
            padding: 0.95rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #F1F5F9;
            color: var(--sige-text);
            font-size: 0.9rem;
        }

        .table-sige tbody tr:hover {
            background-color: #F8FAFC;
        }

        /* Forms */
        .form-label {
            font-weight: 500;
            font-size: 0.875rem;
            color: var(--sige-text);
            margin-bottom: 0.4rem;
        }

        .form-control, .form-select {
            border-color: #CBD5E1;
            border-radius: 0.55rem;
            padding: 0.55rem 0.85rem;
            font-size: 0.9rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--sige-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        /* Badges */
        .badge-soft-success {
            background-color: #D1FAE5;
            color: #065F46;
            font-weight: 600;
        }

        .badge-soft-danger {
            background-color: #FEE2E2;
            color: #991B1B;
            font-weight: 600;
        }

        .badge-soft-warning {
            background-color: #FEF3C7;
            color: #92400E;
            font-weight: 600;
        }

        .badge-soft-primary {
            background-color: #DBEAFE;
            color: #1E40AF;
            font-weight: 600;
        }

        @media (max-width: 991.98px) {
            .sige-sidebar {
                transform: translateX(-100%);
            }
            .sige-sidebar.show {
                transform: translateX(0);
            }
            .sige-main {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar Lateral -->
    <aside class="sige-sidebar" id="sigeSidebar">
        <a href="{{ route('dashboard') }}" class="sige-brand">
            <div class="sige-brand-icon">
                <i class="bi bi-layers-half"></i>
            </div>
            <div>
                <div class="fw-bold fs-5 lh-1">SIGE</div>
                <small class="text-secondary" style="font-size: 0.72rem; color: #94A3B8 !important;">Gestión Empresarial</small>
            </div>
        </a>

        <nav class="sige-nav">
            <div class="sige-nav-section">Principal</div>
            <a href="{{ route('dashboard') }}" class="sige-nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>

            <div class="sige-nav-section">Operaciones</div>
            <a href="{{ route('ventas.index') }}" class="sige-nav-link {{ request()->routeIs('ventas.*') ? 'active' : '' }}">
                <i class="bi bi-cart-check-fill"></i>
                <span>Ventas y POS</span>
            </a>
            <a href="{{ route('clientes.index') }}" class="sige-nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span>Clientes</span>
            </a>
            <a href="{{ route('productos.index') }}" class="sige-nav-link {{ request()->routeIs('productos.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i>
                <span>Productos</span>
            </a>
            <a href="{{ route('inventario.index') }}" class="sige-nav-link {{ request()->routeIs('inventario.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i>
                <span>Inventario</span>
            </a>

            <div class="sige-nav-section">Analítica y Control</div>
            <a href="{{ route('reportes.index') }}" class="sige-nav-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line-fill"></i>
                <span>Reportes</span>
            </a>

            @if(auth()->user()?->esAdministrador())
                <div class="sige-nav-section">Administración</div>
                <a href="{{ route('usuarios.index') }}" class="sige-nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span>Usuarios y Roles</span>
                </a>
            @endif
        </nav>

        <div class="sige-sidebar-footer">
            <div class="d-flex align-items-center justify-content-between">
                <div class="text-truncate me-2">
                    <div class="fw-semibold small text-white text-truncate">{{ auth()->user()?->name }}</div>
                    <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-25" style="font-size: 0.68rem;">
                        {{ auth()->user()?->role?->nombre ?? 'Usuario' }}
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light border-opacity-25" title="Cerrar sesión">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Contenedor Principal -->
    <div class="sige-main">
        <!-- Barra Superior -->
        <header class="sige-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none border" type="button" id="sidebarToggleBtn">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="h5 fw-bold mb-0 text-dark">@yield('page_title', 'Dashboard')</h1>
                    <p class="text-muted small mb-0 d-none d-sm-block">@yield('page_subtitle', 'Sistema Integral de Gestión Empresarial')</p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-light text-secondary border d-none d-xl-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill fw-medium">
                    <span class="rounded-circle bg-success d-inline-block" style="width: 8px; height: 8px;"></span>
                    <span>MySQL Conectado &bull; {{ now()->format('d/m/Y') }}</span>
                </span>

                <a href="{{ route('ventas.create') }}" class="btn btn-primary btn-sm d-none d-md-inline-flex align-items-center gap-2 shadow-sm">
                    <i class="bi bi-plus-lg"></i>
                    <span>Nueva Venta</span>
                </a>

                <div class="vr d-none d-md-block text-secondary opacity-25"></div>

                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="d-none d-sm-block lh-sm">
                        <div class="fw-semibold small text-dark">{{ auth()->user()?->name }}</div>
                        <small class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()?->email }}</small>
                    </div>
                </div>
            </div>
        </header>

        <!-- Contenido de la Vista -->
        <main class="sige-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert" style="background-color: #ECFDF5; color: #065F46;">
                    <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert" style="background-color: #FEF2F2; color: #991B1B;">
                    <i class="bi bi-exclamation-octagon-fill fs-5 text-danger"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert" style="background-color: #FFFBEB; color: #92400E;">
                    <i class="bi bi-exclamation-triangle-fill fs-5 text-warning"></i>
                    <div>{{ session('warning') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background-color: #FEF2F2; color: #991B1B;">
                    <div class="d-flex align-items-center gap-2 fw-semibold mb-1">
                        <i class="bi bi-x-circle-fill text-danger"></i>
                        <span>Por favor corrija los siguientes errores en el formulario:</span>
                    </div>
                    <ul class="mb-0 small ps-4">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="py-3 px-4 border-top bg-white text-muted small d-flex flex-wrap justify-content-between align-items-center">
            <span><strong>SIGE Cloud v1.1</strong> &mdash; Sistema Integral de Gestión Empresarial</span>
            <span class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge badge-soft-primary">
                    <i class="bi bi-hdd-network me-1"></i>Nodo: {{ env('APP_NODE_NAME', gethostname()) }}
                </span>
                <a href="{{ route('api.status') }}" target="_blank" class="badge badge-soft-success text-decoration-none">
                    <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>API &amp; SSL Online
                </a>
                <span>Ingeniería en Desarrollo de Software &bull; Laravel {{ app()->version() }} &bull; PHP {{ PHP_VERSION }}</span>
            </span>
        </footer>
    </div>

    <!-- Modal Global de Confirmación para Eliminar Registros -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>Confirmar Eliminación</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body py-3">
                    <p class="mb-1 text-dark" id="confirmDeleteMessage">¿Está seguro de que desea eliminar este registro?</p>
                    <small class="text-muted">Esta acción verificará la integridad referencial en la base de datos antes de aplicarse.</small>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancelar</button>
                    <form id="confirmDeleteForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash3 me-1"></i> Sí, eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sigeSidebar');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function () {
                    sidebar.classList.toggle('show');
                });
            }

            const deleteModalEl = document.getElementById('confirmDeleteModal');
            if (deleteModalEl) {
                deleteModalEl.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const actionUrl = button.getAttribute('data-action');
                    const itemName = button.getAttribute('data-name') || 'este registro';
                    const form = document.getElementById('confirmDeleteForm');
                    const msg = document.getElementById('confirmDeleteMessage');
                    if (form) {
                        form.setAttribute('action', actionUrl);
                    }
                    if (msg) {
                        msg.textContent = '¿Está seguro de que desea eliminar "' + itemName + '"?';
                    }
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>

