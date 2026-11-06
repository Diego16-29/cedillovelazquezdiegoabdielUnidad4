# Metodología Ágil Scrum — Proyecto SIGE

## 1. Visión del Producto
Desarrollar **SIGE (Sistema Integral de Gestión Empresarial)**, una aplicación web empresarial enfocada en centralizar y automatizar la gestión de usuarios, clientes, catálogo de productos, control de inventario (Kardex), punto de venta transaccional (POS), analítica de reportes ejecutivos, integración de servicios web de terceros y exposición de una API REST segura con Laravel Sanctum.

---

## 2. Roles del Equipo Scrum

| Rol Scrum | Responsable | Responsabilidades Principales |
| :--- | :--- | :--- |
| **Product Owner** | Docente / Evaluador Académico | Definir requerimientos funcionales y no funcionales, priorizar el Product Backlog y validar los incrementos de cada Sprint. |
| **Scrum Master** | Diego Abdiel Cedillo Velázquez | Facilitar la aplicación del marco ágil, gestionar el flujo de ramas en Git, eliminar impedimentos técnicos y asegurar el cumplimiento de la Definición de Terminado (*Definition of Done*). |
| **Development Team** | Diego Abdiel Cedillo Velázquez | Arquitectura MVC + Service/Repository Pattern, diseño de base de datos relacional en MySQL, desarrollo Full Stack (Laravel + Bootstrap 5 + Chart.js), seguridad y pruebas automatizadas PHPUnit. |

---

## 3. Product Backlog Priorizado (Historias de Usuario)

| ID | Historia de Usuario | Prioridad | Estimación (Puntos) | Sprint |
| :--- | :--- | :--- | :--- | :--- |
| **HU-01** | Como Administrador, quiero iniciar sesión de forma segura y recuperar mi contraseña por correo para proteger el acceso al sistema. | Alta | 5 | Sprint 1 |
| **HU-02** | Como Administrador, quiero gestionar usuarios (crear, editar, activar/desactivar y asignar roles Administrador o Empleado) para controlar quién opera el sistema. | Alta | 5 | Sprint 1 |
| **HU-03** | Como Usuario autenticado, quiero gestionar el directorio de clientes y consultar su historial de compras para dar seguimiento comercial. | Alta | 5 | Sprint 2 |
| **HU-04** | Como Usuario autenticado, quiero administrar el catálogo de productos por SKU y categoría con precios de compra/venta para mantener actualizado el catálogo. | Alta | 5 | Sprint 2 |
| **HU-05** | Como Responsable de Almacén, quiero registrar entradas, salidas y ajustes de inventario, y visualizar alertas de stock mínimo en tiempo real. | Alta | 8 | Sprint 2 |
| **HU-06** | Como Ejecutivo de Ventas, quiero registrar ventas con múltiples productos, cálculo automático de subtotal/IVA/total y generación de folio, descontando existencias dentro de una transacción de base de datos. | Crítica | 8 | Sprint 3 |
| **HU-07** | Como Directivo, quiero visualizar un Dashboard ejecutivo con métricas desde MySQL, gráficas interactivas y tipos de cambio internacionales en vivo. | Alta | 5 | Sprint 3 |
| **HU-08** | Como Directivo, quiero filtrar reportes por periodo y exportarlos a PDF y Excel (CSV), además de enviar notificaciones por correo mediante un servicio externo. | Media | 5 | Sprint 3 |
| **HU-09** | Como Integrador Externo, quiero consumir una API REST autenticada con Laravel Sanctum para operar productos, clientes y ventas en formato JSON. | Alta | 8 | Sprint 4 |
| **HU-10** | Como Ingeniero de Calidad, quiero contar con una suite de pruebas automatizadas en PHPUnit que valide seguridad, validaciones, inventario, ventas y API REST. | Alta | 5 | Sprint 4 |

---

## 4. Planificación y Ejecución de Sprints

### Sprint 1: Cimientos Arquitectónicos, Seguridad y Autenticación
- **Objetivo:** Configurar el entorno PHP 8.3 + MySQL nativo (sin XAMPP), diseñar las 8 tablas relacionales, implementar los patrones Repository y Service Layer, el sistema de autenticación con limitación de intentos y el control de acceso basado en roles (`RoleMiddleware`).
- **Ramas Git utilizadas:** `main`, `develop`, `feature/seguridad`, `feature/autenticacion`.
- **Entregable:** Esquema MySQL migrado con seeders iniciales, Login, Recuperación de contraseña y CRUD de Usuarios.

### Sprint 2: Módulos Operativos (Clientes, Productos e Inventario)
- **Objetivo:** Construir la gestión integral de clientes, catálogo de productos con categorías y motor de movimientos de inventario (entradas, salidas, ajustes y alertas de bajo stock).
- **Ramas Git utilizadas:** `feature/clientes`, `feature/productos`, `feature/inventario`.
- **Entregable:** Módulos de Clientes, Productos y Kardex de Inventario 100% conectados a MySQL.

### Sprint 3: Punto de Venta Transaccional, Reportes y Web Services Externos
- **Objetivo:** Implementar el módulo POS de Ventas con transacciones ACID (`DB::transaction` + `lockForUpdate`), comprobantes PDF, Centro de Reportes con exportación PDF/Excel e integración con `ExchangeRate-API` y `Resend / Mailtrap API`.
- **Ramas Git utilizadas:** `feature/ventas`.
- **Entregable:** Flujo completo de ventas, reportes estadísticos con Chart.js y consumo real de servicios externos.

### Sprint 4: API REST Propia (Sanctum), Pruebas PHPUnit y Documentación
- **Objetivo:** Exponer los endpoints RESTful (`/api/productos`, `/api/clientes`, `/api/ventas`), protegerlos con Laravel Sanctum, documentar la colección de Postman y ejecutar la suite de pruebas PHPUnit.
- **Ramas Git utilizadas:** `feature/api`, `develop`, `main`.
- **Entregable:** API REST funcional, pruebas PHPUnit en verde y documentación técnica completa.

---

## 5. Definición de Terminado (Definition of Done - DoD)
1. El código cumple el estándar PSR-12 verificado con **Laravel Pint**.
2. Toda consulta o persistencia utiliza **Eloquent ORM** sobre **MySQL** sin datos estáticos simulados.
3. Las entradas del usuario se validan y sanitizan del lado del servidor mediante `FormRequest`.
4. Las operaciones críticas de inventario y ventas se ejecutan dentro de transacciones de base de datos.
5. Las pruebas automatizadas correspondientes en **PHPUnit** se ejecutan exitosamente sin errores.

