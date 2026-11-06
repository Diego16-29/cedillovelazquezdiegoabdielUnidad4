# Documentación y Resultados de Pruebas (PHPUnit) — SIGE

## 1. Configuración del Entorno de Pruebas
Las pruebas automatizadas están construidas utilizando **PHPUnit 12.5** y se ejecutan directamente sobre el servidor **MySQL / MariaDB** utilizando la base de datos aislada `sige_test` (configurada en `phpunit.xml` con `RefreshDatabase`).

Comando para ejecutar toda la suite:
```bash
php artisan test
```

---

## 2. Matriz de Cobertura de Pruebas Implementadas

| Archivo de Prueba | Caso de Prueba (`test_*`) | Qué Verifica | Resultado |
| :--- | :--- | :--- | :---: |
| `tests/Feature/AuthAndSecurityTest.php` | `test_unauthenticated_user_cannot_access_protected_routes` | Protección de rutas privadas (`/dashboard`, `/clientes`, `/productos`, `/inventario`, `/ventas`, `/usuarios`) redirigiendo a `/login`. | **PASS** |
| `tests/Feature/AuthAndSecurityTest.php` | `test_active_user_can_login_and_logout_successfully` | Inicio de sesión válido con contraseña cifrada (Bcrypt), regeneración de sesión y cierre de sesión. | **PASS** |
| `tests/Feature/AuthAndSecurityTest.php` | `test_inactive_user_cannot_login` | Bloqueo de acceso a usuarios cuya cuenta se encuentra desactivada (`activo = false`). | **PASS** |
| `tests/Feature/AuthAndSecurityTest.php` | `test_login_rate_limiting_blocks_brute_force_attempts` | Limitación de intentos de inicio de sesión tras 5 intentos fallidos consecutivos. | **PASS** |
| `tests/Feature/AuthAndSecurityTest.php` | `test_role_based_access_control_allows_admin_and_blocks_empleado_on_user_management` | Control de acceso basado en roles: `Empleado` recibe HTTP `403 Forbidden` en `/usuarios`, mientras que `Administrador` accede y registra usuarios. | **PASS** |
| `tests/Feature/ClientesProductosInventarioTest.php` | `test_can_register_edit_and_validate_cliente` | Validación server-side de campos obligatorios, sanitización de etiquetas HTML (`strip_tags`), alta y edición de clientes en MySQL. | **PASS** |
| `tests/Feature/ClientesProductosInventarioTest.php` | `test_can_register_producto_and_reject_invalid_prices` | Validación de regla `precio_venta >= precio_compra`, conversión de SKU a mayúsculas, registro de producto y creación automática de movimiento inicial de inventario. | **PASS** |
| `tests/Feature/ClientesProductosInventarioTest.php` | `test_inventory_movements_update_stock_correctly_and_prevent_negative_stock` | Entradas (+), salidas (-), ajustes (=) de existencias y rechazo de salidas que excedan la existencia disponible. | **PASS** |
| `tests/Feature/VentasTransaccionalesTest.php` | `test_registrar_venta_decrements_product_stock_and_creates_inventory_movement` | Registro de venta con múltiples productos, cálculo de subtotal/IVA(16%)/total, descuento automático de existencias y registro en `inventario_movimientos`. | **PASS** |
| `tests/Feature/VentasTransaccionalesTest.php` | `test_venta_transaction_rolls_back_completely_when_stock_is_insufficient` | Atomicidad de `DB::transaction`: si una partida no tiene stock suficiente, se revierte toda la operación sin alterar existencias de los demás productos. | **PASS** |
| `tests/Feature/ApiRestSanctumTest.php` | `test_private_api_endpoints_reject_unauthenticated_requests` | Protección de `/api/productos`, `/api/clientes` y `/api/ventas` devolviendo HTTP `401 Unauthorized` sin token Bearer. | **PASS** |
| `tests/Feature/ApiRestSanctumTest.php` | `test_api_login_issues_sanctum_bearer_token` | Emisión de token Bearer mediante Laravel Sanctum en `POST /api/login`. | **PASS** |
| `tests/Feature/ApiRestSanctumTest.php` | `test_productos_api_crud_endpoints_work_correctly` | `POST`, `GET`, `PUT` y `DELETE` sobre `/api/productos` verificando códigos `201`, `200` y `404`. | **PASS** |
| `tests/Feature/ApiRestSanctumTest.php` | `test_clientes_and_ventas_api_endpoints_work_correctly` | CRUD de `/api/clientes` y registro de venta en `POST /api/ventas` verificando descuento de inventario vía API. | **PASS** |
| `tests/Feature/ExternalWebServicesTest.php` | `test_exchange_rate_service_parses_rates_and_handles_http_errors_gracefully` | Consumo y conversión de tasas de cambio (`USD`, `EUR`, `CAD`, `GBP` a `MXN`) en `ExchangeRateService`. | **PASS** |
| `tests/Feature/ExternalWebServicesTest.php` | `test_external_mail_service_sends_request_and_returns_status` | Despacho de correo HTML mediante `ExternalMailService` hacia el endpoint REST externo. | **PASS** |
| `tests/Feature/ExampleTest.php` | `test_guest_accessing_root_is_redirected_to_login` | Redirección de la ruta raíz `/` hacia `/login` para visitantes no autenticados. | **PASS** |
| `tests/Unit/ExampleTest.php` | `test_that_true_is_true` | Verificación base del motor de pruebas unitarias. | **PASS** |

---

## 3. Resumen de Ejecución Real
- **Total de pruebas ejecutadas:** 18
- **Pruebas aprobadas:** 18 (100%)
- **Total de aserciones (Assertions):** 117
- **Fallos / Errores:** 0

