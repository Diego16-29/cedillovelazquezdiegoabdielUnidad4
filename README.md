# SIGE — Sistema Integral de Gestión Empresarial

Aplicación web empresarial desarrollada con **Laravel**, **MySQL**, **Bootstrap 5** y **Chart.js** para el proyecto académico de **Ingeniería en Desarrollo de Software**. Centraliza la administración de usuarios y roles, clientes, catálogo de productos, control de inventario (Kardex), punto de venta transaccional (POS), reportes ejecutivos (PDF/Excel), integración con servicios web de terceros y una API REST propia protegida con **Laravel Sanctum**.

---

## 1. Descripción General
**SIGE** permite operar una pequeña o mediana empresa bajo una arquitectura limpia (**MVC + Repository Pattern + Service Layer Pattern + Dependency Injection**), garantizando que toda la información operativa provenga en tiempo real de **MySQL** y que las ventas afecten automáticamente las existencias mediante transacciones ACID (`DB::transaction` + `lockForUpdate`).

---

## 2. Tecnologías Utilizadas

### Backend
- **PHP 8.3** (Ejecución directa por CLI/Servidor integrado sin XAMPP)
- **Laravel Framework**
- **Eloquent ORM**
- **Laravel Sanctum** (Autenticación de API REST mediante tokens Bearer)
- **DomPDF (`barryvdh/laravel-dompdf`)** (Generación de comprobantes y reportes ejecutivos en PDF)

### Frontend
- **HTML5 & CSS3** (Paleta corporativa `#F5F6FA`, `#172033`, `#2563EB`, `#FFFFFF`, `#1E293B`, `#64748B`)
- **Bootstrap 5.3 & Bootstrap Icons**
- **Blade Templates**
- **JavaScript ES6+ & Chart.js 4.4**

### Base de Datos y Herramientas
- **MySQL / MariaDB** (Relacional con llaves foráneas, restricciones e índices)
- **Git & GitHub** (Flujo Gitflow: `main`, `develop`, `feature/*`)
- **Postman** (Colección incluida en `DOCUMENTACION/SIGE_Postman_Collection.json`)
- **PHPUnit 12.5** (Suite de pruebas automatizadas)

---

## 3. Requisitos del Sistema
- **PHP** >= 8.2 con extensiones `pdo_mysql`, `mbstring`, `openssl`, `curl`, `gd`, `zip`, `bcmath`.
- **Composer** >= 2.x.
- **Servidor MySQL / MariaDB** activo en el puerto `3306` (Sin utilizar XAMPP).
- **Git** >= 2.x.

---

## 4. Instalación y Configuración Paso a Paso

1. **Clonar el repositorio:**
   ```bash
   git clone https://github.com/Diego16-29/CedilloVelazquezDiegoAbdiel_DWI_U3.git
   cd CedilloVelazquezDiegoAbdiel_DWI_U3
   ```

2. **Instalar dependencias de PHP con Composer:**
   ```bash
   composer install
   ```

3. **Configurar el archivo de variables de entorno:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Crear las bases de datos en MySQL (`sige_db` y `sige_test`):**
   ```sql
   CREATE DATABASE IF NOT EXISTS sige_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE IF NOT EXISTS sige_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. **Ejecutar migraciones y seeders de demostración:**
   ```bash
   php artisan migrate:fresh --seed
   ```

---

## 5. Variables de Entorno Necesarias (`.env`)

```env
APP_NAME="SIGE - Sistema Integral de Gestión Empresarial"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sige_db
DB_USERNAME=root
DB_PASSWORD=

# Web Service Externo 1: API de Tipo de Cambio
EXCHANGE_RATE_API_URL=https://open.er-api.com/v6/latest/MXN
EXCHANGE_RATE_FALLBACK_URL=https://api.frankfurter.dev/v1/latest
EXCHANGE_RATE_BASE_CURRENCY=MXN

# Web Service Externo 2: Servicio de Correo Electrónico (Resend / Mailtrap)
RESEND_API_URL=https://api.resend.com/emails
RESEND_API_KEY=
MAILTRAP_API_URL=https://sandbox.api.mailtrap.io/api/send
MAILTRAP_API_TOKEN=
MAILTRAP_INBOX_ID=
```

---

## 6. Comandos para Ejecutar el Proyecto

- **Iniciar el servidor de desarrollo de Laravel Artisan:**
  ```bash
  php artisan serve
  ```
  Acceder desde el navegador en: `http://127.0.0.1:8000`

- **Ejecutar las pruebas automatizadas con PHPUnit:**
  ```bash
  php artisan test
  ```

- **Verificar estilo de código con Laravel Pint:**
  ```bash
  vendor/bin/pint
  ```

---

## 7. Credenciales de Demostración

El seeder (`DatabaseSeeder.php`) crea los siguientes usuarios listos para evaluación:

| Rol | Correo Electrónico | Contraseña | Permisos |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin@sige.com` | `Admin1234*` | Acceso total (incluyendo gestión de Usuarios y Roles). |
| **Empleado (Ventas)** | `empleado@sige.com` | `Empleado1234*` | Acceso a Dashboard, Clientes, Productos, Inventario, Ventas y Reportes. |
| **Empleado (Almacén)** | `almacen@sige.com` | `Empleado1234*` | Acceso a Dashboard, Clientes, Productos, Inventario, Ventas y Reportes. |

---

## 8. Documentación de la API REST Propia

La colección lista para importar en **Postman** se encuentra en [`DOCUMENTACION/SIGE_Postman_Collection.json`](DOCUMENTACION/SIGE_Postman_Collection.json).

- **Autenticación:** `POST /api/login` (devuelve `access_token` Bearer de Laravel Sanctum) y `POST /api/logout`.
- **Productos:**
  - `GET /api/productos`
  - `GET /api/productos/{id}`
  - `POST /api/productos`
  - `PUT /api/productos/{id}`
  - `DELETE /api/productos/{id}`
- **Clientes:**
  - `GET /api/clientes`
  - `GET /api/clientes/{id}`
  - `POST /api/clientes`
  - `PUT /api/clientes/{id}`
  - `DELETE /api/clientes/{id}`
- **Ventas:**
  - `GET /api/ventas`
  - `GET /api/ventas/{id}`
  - `POST /api/ventas`

---

## 9. Integraciones de Web Services Externos

1. **API de Tipo de Cambio (`ExchangeRateService`):**
   - Consulta en tiempo real `https://open.er-api.com/v6/latest/MXN` (y `https://api.frankfurter.dev/v1/latest` como respaldo) para mostrar las cotizaciones `USD`, `EUR`, `CAD` y `GBP` en el Dashboard ejecutivo.
2. **Servicio Externo de Correo Electrónico (`ExternalMailService`):**
   - Integra los endpoints REST de **Resend** (`POST https://api.resend.com/emails`) y **Mailtrap** (`POST https://sandbox.api.mailtrap.io/api/send`) para el envío de enlaces de recuperación de contraseña y notificaciones operativas desde el Dashboard.

---

## 10. Documentación Técnica Complementaria
En la carpeta [`DOCUMENTACION/`](DOCUMENTACION/) se encuentran los manuales detallados del proyecto:
- [`DOCUMENTACION/Metodologia-Scrum.md`](DOCUMENTACION/Metodologia-Scrum.md)
- [`DOCUMENTACION/Arquitectura.md`](DOCUMENTACION/Arquitectura.md)
- [`DOCUMENTACION/Seguridad.md`](DOCUMENTACION/Seguridad.md)
- [`DOCUMENTACION/Web-Services.md`](DOCUMENTACION/Web-Services.md)
- [`DOCUMENTACION/Pruebas.md`](DOCUMENTACION/Pruebas.md)
- [`DOCUMENTACION/SIGE_Postman_Collection.json`](DOCUMENTACION/SIGE_Postman_Collection.json)
