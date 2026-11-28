# Infraestructura de Contenedores y Despliegue en la Nube — SIGE (Saber Hacer Unidad 4)

## 1. Arquitectura de Despliegue en Contenedores y Nube

El proyecto **SIGE (Sistema Integral de Gestión Empresarial)** se encuentra contenedorizado mediante **Docker** y **Docker Compose**, e integrado con infraestructura de publicación en la nube (**Cloudflare Edge Network / Render Cloud IaC**), cumpliendo los seis ejes técnicos de la **Unidad 4**:

```
                     [ Internet / Clientes Web y API REST ]
                                       │
                                       ▼
          [ Dominio Cloud + Certificado SSL/TLS (HTTPS Puerto 443) ]
  (sige-empresarial.com / https://doctrine-charge-promoted-record.trycloudflare.com)
                                       │
                                       ▼
        [ Balanceador de Cargas (sige-lb: Nginx 1.27 / SIGE-Cluster-LB) ]
               Algoritmo Round-Robin + Healthcheck + Failover
                      ┌────────────────┴────────────────┐
                      ▼                                 ▼
     [ Servidor de Aplicaciones #1 ]   [ Servidor de Aplicaciones #2 ]
      Contenedor: sige-app-node-1       Contenedor: sige-app-node-2
       Nodo: SIGE-APP-NODE-01            Nodo: SIGE-APP-NODE-02
       (PHP 8.3 + Laravel SIGE)          (PHP 8.3 + Laravel SIGE)
                      └────────────────┬────────────────┘
                                       ▼
               [ Servidor de Base de Datos Relacional (sige-db) ]
                 Contenedor: sige-mysql-db (MySQL 8.4 / MariaDB)
                      Volumen Persistente: sige_mysql_data
```

---

## 2. Componentes Implementados en el Repositorio

| Componente Solicitado | Archivo(s) en el Repositorio | Descripción Técnica |
| :--- | :--- | :--- |
| **1. Servidor de aplicaciones** | [`Dockerfile`](../Dockerfile), [`docker/entrypoint.sh`](../docker/entrypoint.sh), [`docker-compose.yml`](../docker-compose.yml) | Imagen `php:8.3-cli-alpine` con extensiones `pdo_mysql`, `gd`, `intl`, `zip`, `bcmath`, `opcache` y Composer. Despliega dos nodos activos (`SIGE-APP-NODE-01` y `SIGE-APP-NODE-02`). |
| **2. Servidor de base de datos** | [`docker-compose.yml`](../docker-compose.yml) (`servicio sige-db`) | Contenedor `mysql:8.4` (`sige-mysql-db`) con base de datos `sige_db`, red privada `sige_backend_net`, `healthcheck` automático y volumen persistente `sige_mysql_data`. |
| **3. Balanceo de cargas** | [`docker/nginx/load-balancer.conf`](../docker/nginx/load-balancer.conf), [`docker/load-balancer-proxy.py`](../docker/load-balancer-proxy.py) | Bloque `upstream sige_app_cluster` con distribución **Round-Robin**, cabeceras de auditoría `X-Load-Balancer: SIGE-Cluster-LB` y `X-Upstream-Node`, y conmutación por error (*failover*). |
| **4. Configuración de dominio** | [`docker/nginx/load-balancer.conf`](../docker/nginx/load-balancer.conf), [`render.yaml`](../render.yaml) | Dominio virtual `sige-empresarial.com` (`www.sige-empresarial.com`) y publicación en Internet mediante subdominio cloud en la red perimetral de Cloudflare (`*.trycloudflare.com`). |
| **5. Certificados de seguridad** | [`docker/ssl/sige-empresarial.crt`](../docker/ssl/sige-empresarial.crt), [`docker/ssl/generar-certificado.sh`](../docker/ssl/generar-certificado.sh) | Certificado digital X.509 RSA-2048 con `Subject Alternative Name (SAN)` para `sige-empresarial.com` y `localhost`, protocolos `TLSv1.2` / `TLSv1.3` y certificado público SSL de Cloudflare Edge en la URL de publicación. |
| **6. Pruebas de liberación** | [`tests/Feature/*`](../tests/Feature/) | Suite de 18 pruebas automatizadas (117 aserciones) en PHPUnit ejecutadas antes de la liberación del servicio. |

---

## 3. Comandos de Despliegue y Verificación

1. **Levantar la infraestructura completa con Docker Compose:**
   ```bash
   docker compose up -d --build
   ```
2. **Verificar el balanceo de cargas Round-Robin entre los nodos de aplicación:**
   ```bash
   curl -i https://doctrine-charge-promoted-record.trycloudflare.com/api/status
   ```
3. **Ejecutar las pruebas de liberación:**
   ```bash
   php artisan test
   ```
