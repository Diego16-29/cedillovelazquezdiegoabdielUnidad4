# Documentación de Web Services (Externos y API REST Propia) — SIGE

## Parte 1: Integración de Web Services de Terceros

### 1. Servicio Externo de Tipo de Cambio (`ExchangeRateService`)
- **Ubicación:** `app/Services/ExchangeRateService.php`
- **Propósito:** Consultar en tiempo real las tasas de cambio internacionales frente al Peso Mexicano (`MXN`) y mostrarlas en el Dashboard ejecutivo (`USD/MXN`, `EUR/MXN`, `CAD/MXN`, `GBP/MXN`).
- **Endpoints Consumidos:**
  - **Primario:** `GET https://open.er-api.com/v6/latest/MXN` (ExchangeRate-API Open Access)
  - **Respaldo (Fallback):** `GET https://api.frankfurter.dev/v1/latest?base=MXN&symbols=USD,EUR,CAD,GBP` (Banco Central Europeo)
- **Variables de Entorno (`.env`):**
  ```env
  EXCHANGE_RATE_API_URL=https://open.er-api.com/v6/latest/MXN
  EXCHANGE_RATE_FALLBACK_URL=https://api.frankfurter.dev/v1/latest
  EXCHANGE_RATE_BASE_CURRENCY=MXN
  ```
- **Manejo de Errores y Caché:**
  - Timeout configurado en 8 segundos (`Http::timeout(8)->acceptJson()->get(...)`).
  - Almacenamiento en caché durante 30 minutos con opción de actualización forzada en vivo desde el botón **"Actualizar en Vivo"** del Dashboard (`?refresh_fx=1`).
  - Si ambos endpoints fallan por falta de conexión a Internet, el servicio captura la excepción, registra el aviso en el log y presenta el estado de error real en la interfaz sin simular valores falsos.

---

### 2. Servicio Externo de Correo Electrónico (`ExternalMailService`)
- **Ubicación:** `app/Services/ExternalMailService.php`
- **Propósito:** Despachar correos electrónicos transaccionales (recuperación de contraseña y notificaciones operativas desde el Dashboard) consumiendo APIs REST reales de terceros.
- **Endpoints Consumidos:**
  - **Resend REST API:** `POST https://api.resend.com/emails` (Autenticación `Bearer ${RESEND_API_KEY}`)
  - **Mailtrap Email Sending API:** `POST https://sandbox.api.mailtrap.io/api/send/{inbox_id}` (Autenticación `Bearer ${MAILTRAP_API_TOKEN}`)
- **Variables de Entorno (`.env`):**
  ```env
  RESEND_API_URL=https://api.resend.com/emails
  RESEND_API_KEY=re_tu_api_key_real
  MAILTRAP_API_URL=https://sandbox.api.mailtrap.io/api/send
  MAILTRAP_API_TOKEN=tu_token_mailtrap
  MAILTRAP_INBOX_ID=tu_inbox_id
  ```
- **Demostración en el Sistema:**
  - Desde el Dashboard (**"Probar Envío"**) o desde **Recuperar Contraseña** (`/forgot-password`), el sistema ejecuta la petición HTTP `POST` real y muestra en pantalla el proveedor utilizado, el endpoint, el código de estado HTTP devuelto y el cuerpo JSON de respuesta.

---

## Parte 2: API REST Propia del Sistema SIGE

### Autenticación con Laravel Sanctum
Todos los endpoints de recursos están protegidos por el middleware `auth:sanctum`. Para consumirlos desde **Postman** o cualquier cliente HTTP:

1. Solicitar un token en `POST /api/login`.
2. Incluir en las cabeceras de cada petición subsecuente:
   - `Accept: application/json`
   - `Content-Type: application/json`
   - `Authorization: Bearer {ACCESS_TOKEN}`

---

### Catálogo de Endpoints Implementados

#### A) Autenticación API
| Método | Endpoint | Descripción | Códigos HTTP |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/login` | Valida credenciales y emite un token Bearer de Laravel Sanctum. | `200`, `401`, `403`, `422` |
| `POST` | `/api/logout` | Revoca el token Bearer actual en la tabla `personal_access_tokens`. | `200`, `401` |
| `GET` | `/api/user` | Devuelve el perfil y rol del usuario autenticado. | `200`, `401` |

**Ejemplo `POST /api/login`:**
```json
{
  "email": "admin@sige.com",
  "password": "Admin1234*",
  "device_name": "postman-client"
}
```

---

#### B) Productos (`/api/productos`)
| Método | Endpoint | Descripción | Códigos HTTP |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/productos` | Lista paginada de productos (filtros opcionales: `?buscar=`, `?categoria_id=`, `?bajo_stock=1`). | `200`, `401` |
| `GET` | `/api/productos/{id}` | Consulta el detalle de un producto por su ID. | `200`, `401`, `404` |
| `POST` | `/api/productos` | Registra un nuevo producto y genera su movimiento inicial de inventario. | `201`, `401`, `422` |
| `PUT` | `/api/productos/{id}` | Actualiza los datos de un producto existente. | `200`, `401`, `404`, `422` |
| `DELETE` | `/api/productos/{id}` | Elimina un producto (o lo desactiva si tiene ventas históricas). | `200`, `401`, `404` |

**Ejemplo `POST /api/productos`:**
```json
{
  "categoria_id": 1,
  "sku": "LAP-API-100",
  "nombre": "Laptop ProBook 450 G10",
  "descripcion": "Intel Core i7, 16GB RAM, 512GB SSD",
  "precio_compra": 13500.00,
  "precio_venta": 17900.00,
  "existencias": 10,
  "stock_minimo": 3
}
```

---

#### C) Clientes (`/api/clientes`)
| Método | Endpoint | Descripción | Códigos HTTP |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/clientes` | Lista paginada de clientes (filtro opcional: `?buscar=`). | `200`, `401` |
| `GET` | `/api/clientes/{id}` | Consulta un cliente por ID incluyendo conteo y monto de compras. | `200`, `401`, `404` |
| `POST` | `/api/clientes` | Registra un nuevo cliente validando correo único. | `201`, `401`, `422` |
| `PUT` | `/api/clientes/{id}` | Actualiza la información de un cliente existente. | `200`, `401`, `404`, `422` |
| `DELETE` | `/api/clientes/{id}` | Elimina un cliente (o lo desactiva si tiene ventas asociadas). | `200`, `401`, `404` |

**Ejemplo `POST /api/clientes`:**
```json
{
  "nombre": "Valeria",
  "apellidos": "Ortega Salgado",
  "email": "valeria.ortega@empresa.mx",
  "telefono": "5512903478",
  "direccion": "Av. Insurgentes Sur 800, CDMX",
  "fecha_registro": "2026-11-05"
}
```

---

#### D) Ventas (`/api/ventas`)
| Método | Endpoint | Descripción | Códigos HTTP |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/ventas` | Lista paginada de ventas con cliente, vendedor y partidas. | `200`, `401` |
| `GET` | `/api/ventas/{id}` | Consulta el detalle íntegro de una venta por ID. | `200`, `401`, `404` |
| `POST` | `/api/ventas` | Registra una venta transaccional, calcula subtotal/IVA/total y descuenta existencias automáticamente. | `201`, `401`, `422` |

**Ejemplo `POST /api/ventas`:**
```json
{
  "cliente_id": 1,
  "metodo_pago": "transferencia",
  "notas": "Pedido corporativo vía API REST",
  "aplicar_iva": true,
  "productos": [
    {
      "producto_id": 1,
      "cantidad": 2
    },
    {
      "producto_id": 3,
      "cantidad": 1
    }
  ]
}
```

