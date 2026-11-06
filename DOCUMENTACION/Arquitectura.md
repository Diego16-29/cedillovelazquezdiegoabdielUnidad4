# Arquitectura de Software y Patrones de Diseño — SIGE

## 1. Estilo Arquitectónico Principal: MVC Extendido por Capas
El **Sistema Integral de Gestión Empresarial (SIGE)** está construido sobre **Laravel** siguiendo el patrón arquitectónico **Modelo-Vista-Controlador (MVC)**, enriquecido con una **Capa de Servicios (Service Layer)** y una **Capa de Repositorios (Repository Pattern)** para evitar controladores sobrecargados (*Fat Controllers*) y garantizar alta cohesión, bajo acoplamiento y facilidad de pruebas.

```
[ Cliente Web / API REST (Postman) ]
                 │
                 ▼
[ Middleware de Seguridad (Auth, ActiveUser, Role, Throttle, CSRF, Sanctum) ]
                 │
                 ▼
[ Form Requests (Validación y Sanitización Server-Side) ]
                 │
                 ▼
[ Controllers (Web Controllers / API Controllers) ]
        │                                │
        ▼                                ▼
[ Service Layer ]               [ Repository Contracts & Eloquent ]
(VentaService, InventarioService, (ClienteRepository, ProductoRepository,
 ReporteService, ExchangeRate,     VentaRepository)
 ExternalMailService)                    │
        │                                │
        └──────────────┬─────────────────┘
                       ▼
        [ Eloquent Models (MySQL 8 / MariaDB) ]
```

---

## 2. Separación de Responsabilidades

1. **Models (`app/Models/`)**:
   - Representan las entidades del dominio relacional en MySQL: `Role`, `User`, `Cliente`, `Categoria`, `Producto`, `InventarioMovimiento`, `Venta`, `VentaDetalle`.
   - Contienen relaciones Eloquent (`BelongsTo`, `HasMany`), *query scopes* reutilizables (`scopeBuscar`, `scopeConStockBajo`) y *casts* de tipos.
2. **Views (`resources/views/`)**:
   - Plantillas **Blade** organizadas modularmente con **Bootstrap 5.3**, **Bootstrap Icons** y **Chart.js**, respetando la paleta corporativa (`#F5F6FA`, `#172033`, `#2563EB`, `#FFFFFF`, `#1E293B`, `#64748B`).
   - No ejecutan consultas SQL ni lógica de negocio; únicamente presentan información provista por los controladores.
3. **Controllers (`app/Http/Controllers/Auth`, `Web`, `Api`)**:
   - Reciben las peticiones HTTP ya validadas por los `FormRequest`, invocan al repositorio o servicio inyectado por constructor y devuelven la vista Blade o el `JsonResource` correspondiente.
4. **Services (`app/Services/`)**:
   - Encapsulan la lógica de negocio compleja, transacciones atómicas (`DB::transaction`) e integraciones HTTP con servicios externos:
     - `VentaService`: Cálculo de subtotales/impuestos/totales, bloqueo pesimista (`lockForUpdate`), generación de folios únicos (`VTA-YYYYMM-XXXX`), descuento automático de existencias y registro del movimiento de inventario.
     - `InventarioService`: Gestión transaccional de entradas, salidas y ajustes físicos validando que el stock nunca sea negativo.
     - `ReporteService`: Consultas agregadas optimizadas para el Dashboard y el Centro de Reportes.
     - `ExchangeRateService`: Consumo del Web Service externo de divisas con caché y respaldo (*fallback*).
     - `ExternalMailService`: Consumo del Web Service externo de correo electrónico (Resend API / Mailtrap API).
5. **Repositories (`app/Repositories/Contracts` y `app/Repositories/Eloquent`)**:
   - Abstraen las operaciones de consulta, filtrado y persistencia mediante contratos (`ClienteRepositoryInterface`, `ProductoRepositoryInterface`, `VentaRepositoryInterface`) vinculados en `AppServiceProvider`.
6. **Middleware (`app/Http/Middleware/`)**:
   - `RoleMiddleware`: Control de acceso basado en roles (`administrador`, `empleado`).
   - `ActiveUserMiddleware`: Bloqueo inmediato de cuentas desactivadas tanto en sesiones web como en tokens de API.
7. **Requests (`app/Http/Requests/`)**:
   - Validación declarativa y sanitización previa (`strip_tags`, `trim`, `strtolower`, `strtoupper`) en `prepareForValidation()`.
8. **API Resources (`app/Http/Resources/`)**:
   - `ProductoResource`, `ClienteResource` y `VentaResource`: Estandarizan la serialización JSON de los endpoints REST.

---

## 3. Patrones de Diseño Implementados

| Patrón de Diseño | Ubicación en el Código | Propósito Técnico |
| :--- | :--- | :--- |
| **MVC (Model-View-Controller)** | `app/Models`, `resources/views`, `app/Http/Controllers` | Separar los datos, la interfaz de usuario y el control de flujo HTTP. |
| **Repository Pattern** | `app/Repositories/Contracts/*` y `app/Repositories/Eloquent/*` | Desacoplar los controladores de las consultas específicas de Eloquent ORM. |
| **Service Layer Pattern** | `app/Services/*` | Centralizar reglas de negocio críticas, transacciones ACID y consumo de APIs de terceros. |
| **Dependency Injection (IoC)** | `app/Providers/AppServiceProvider.php` y constructores de controladores | Inyectar implementaciones concretas a partir de interfaces mediante el contenedor de inversión de control de Laravel. |

---

## 4. Diseño Relacional de Base de Datos (MySQL)

El esquema relacional consta de **8 tablas principales** de negocio más las tablas de infraestructura de Laravel (`sessions`, `cache`, `jobs`, `personal_access_tokens`):

- `roles` (1) ─── (N) `users` (`role_id` FK)
- `categorias` (1) ─── (N) `productos` (`categoria_id` FK)
- `productos` (1) ─── (N) `inventario_movimientos` (`producto_id` FK)
- `users` (1) ─── (N) `inventario_movimientos` (`user_id` FK)
- `clientes` (1) ─── (N) `ventas` (`cliente_id` FK)
- `users` (1) ─── (N) `ventas` (`user_id` FK)
- `ventas` (1) ─── (N) `venta_detalles` (`venta_id` FK con `cascadeOnDelete`)
- `productos` (1) ─── (N) `venta_detalles` (`producto_id` FK con `restrictOnDelete`)

