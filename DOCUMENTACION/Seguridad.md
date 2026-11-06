# Mecanismos de Seguridad Implementados — SIGE

El proyecto **SIGE** implementa los **12 mecanismos de seguridad** solicitados en los requisitos académicos de Ingeniería en Desarrollo de Software. A continuación se detalla cada mecanismo y su ubicación exacta en el código fuente:

---

## 1. Hashing de Contraseñas
- **Implementación:** Todas las contraseñas se cifran utilizando el algoritmo **Bcrypt** (`BCRYPT_ROUNDS=12` en `.env`) mediante `Hash::make()` y el cast `'password' => 'hashed'` en `app/Models/User.php`.
- **Archivos:** `app/Models/User.php`, `app/Http/Controllers/Web/UsuarioController.php`, `database/seeders/DatabaseSeeder.php`.

## 2. Protección CSRF en Formularios
- **Implementación:** Todos los formularios Blade (`POST`, `PUT`, `PATCH`, `DELETE`) incluyen la directiva `@csrf` y el encabezado `<meta name="csrf-token" content="{{ csrf_token() }}">`, validados automáticamente por el middleware `VerifyCsrfToken` del grupo `web`.
- **Archivos:** `resources/views/layouts/app.blade.php`, `resources/views/auth/*.blade.php`, `resources/views/**/*.blade.php`.

## 3. Validación del Lado del Servidor
- **Implementación:** Cada operación de escritura cuenta con su clase `FormRequest` dedicada que valida tipos de datos, longitudes máximas, unicidad en base de datos (`Rule::unique`), existencia de llaves foráneas (`exists:tabla,id`) y reglas de negocio (como `precio_venta >= precio_compra`).
- **Archivos:** `app/Http/Requests/StoreUserRequest.php`, `UpdateUserRequest.php`, `StoreClienteRequest.php`, `UpdateClienteRequest.php`, `StoreProductoRequest.php`, `UpdateProductoRequest.php`, `StoreInventarioMovimientoRequest.php`, `StoreVentaRequest.php`.

## 4. Protección contra SQL Injection
- **Implementación:** El 100% de las consultas a MySQL utiliza **Eloquent ORM** y el **Query Builder** con parámetros enlazados (*prepared statements* vía PDO). No se concatenan variables de usuario en sentencias SQL crudas.
- **Archivos:** `app/Repositories/Eloquent/*`, `app/Services/ReporteService.php`, `app/Models/*`.

## 5. Middleware para Proteger Rutas
- **Implementación:** Las rutas privadas del sistema están agrupadas bajo `Route::middleware(['auth', 'active'])` en `routes/web.php`, redirigiendo cualquier petición no autenticada a `/login` y cerrando inmediatamente la sesión si una cuenta es desactivada.
- **Archivos:** `routes/web.php`, `app/Http/Middleware/ActiveUserMiddleware.php`, `bootstrap/app.php`.

## 6. Control de Acceso Basado en Roles (RBAC)
- **Implementación:** Se implementó `RoleMiddleware` (registrado con el alias `role`) que verifica el rol asignado al usuario (`administrador` o `empleado`). El módulo de gestión y registro de usuarios (`/usuarios/*`) está protegido por `middleware('role:administrador')` y por `authorize()` en `StoreUserRequest` y `UpdateUserRequest`.
- **Archivos:** `app/Http/Middleware/RoleMiddleware.php`, `app/Models/User.php`, `routes/web.php`.

## 7. Protección de Endpoints Privados (API REST)
- **Implementación:** Todos los endpoints de recursos (`/api/productos`, `/api/clientes`, `/api/ventas`) están protegidos mediante **Laravel Sanctum** (`middleware(['auth:sanctum', 'active'])`). Cualquier petición sin un token Bearer válido recibe una respuesta JSON `401 Unauthorized`.
- **Archivos:** `routes/api.php`, `app/Http/Controllers/Api/AuthApiController.php`.

## 8. Validación y Sanitización de Datos (Prevención XSS)
- **Implementación:** En el método `prepareForValidation()` de cada `FormRequest` se aplica sanitización mediante `strip_tags()`, `trim()`, `strtolower()` y `strtoupper()` antes de validar y persistir. En las vistas Blade todas las salidas utilizan doble llave `{{ $variable }}` que escapa caracteres HTML automáticamente.
- **Archivos:** `app/Http/Requests/*.php`, `resources/views/**/*.blade.php`.

## 9. Protección contra Acceso No Autorizado
- **Implementación:**
  - Regeneración de ID de sesión tras iniciar sesión (`$request->session()->regenerate()`) para prevenir *Session Fixation*.
  - Invalidación de sesión y regeneración de token CSRF al cerrar sesión (`$request->session()->invalidate()`, `$request->session()->regenerateToken()`).
  - Restricción para impedir que un administrador elimine o desactive su propia cuenta en sesión activa.
- **Archivos:** `app/Http/Controllers/Auth/AuthController.php`, `app/Http/Controllers/Web/UsuarioController.php`.

## 10. Variables Sensibles Almacenadas en `.env`
- **Implementación:** Credenciales de MySQL (`DB_USERNAME`, `DB_PASSWORD`), llave criptográfica (`APP_KEY`) y llaves de Web Services externos (`RESEND_API_KEY`, `MAILTRAP_API_TOKEN`, `EXCHANGE_RATE_API_URL`) se leen exclusivamente desde `.env` a través de `config/services.php` y `config/database.php`. El archivo `.env` está excluido en `.gitignore`.
- **Archivos:** `.env.example`, `.gitignore`, `config/services.php`.

## 11. Manejo Seguro de Errores y Transacciones
- **Implementación:**
  - Configuración en `bootstrap/app.php` para responder siempre con estructuras JSON controladas en peticiones a `/api/*`.
  - Uso de transacciones `DB::transaction()` con bloqueo de filas `lockForUpdate()` en `VentaService` e `InventarioService` para evitar condiciones de carrera e inconsistencias de stock.
  - Captura de excepciones de red (`Throwable`) en los servicios externos registrando el detalle técnico en `storage/logs/laravel.log` sin exponer trazas sensibles al usuario final.
- **Archivos:** `bootstrap/app.php`, `app/Services/VentaService.php`, `app/Services/ExchangeRateService.php`, `app/Services/ExternalMailService.php`.

## 12. Limitación de Intentos de Inicio de Sesión (Rate Limiting)
- **Implementación:** `LoginRequest` y `RateLimiter::for('login')` en `AppServiceProvider` limitan a un máximo de **5 intentos fallidos por minuto** por combinación de correo electrónico e dirección IP (`email|ip`), bloqueando ataques de fuerza bruta y disparando el evento `Illuminate\Auth\Events\Lockout`.
- **Archivos:** `app/Http/Requests/LoginRequest.php`, `app/Providers/AppServiceProvider.php`, `routes/web.php`, `routes/api.php`.

