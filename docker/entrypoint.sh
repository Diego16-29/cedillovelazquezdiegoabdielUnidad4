#!/usr/bin/env bash
set -e

echo "=========================================================="
echo " Iniciando Servidor de Aplicaciones SIGE: ${APP_NODE_NAME:-$(hostname)}"
echo "=========================================================="

if [ ! -f ".env" ]; then
    cp .env.example .env
fi

# Esperar a que el Servidor de Base de Datos MySQL este disponible
if [ -n "$DB_HOST" ]; then
    echo "Esperando conexion con el Servidor de Base de Datos ($DB_HOST:${DB_PORT:-3306})..."
    MAX_TRIES=30
    COUNT=0
    until php -r "new PDO('mysql:host='.getenv('DB_HOST').';port='.(getenv('DB_PORT')?:3306), getenv('DB_USERNAME'), getenv('DB_PASSWORD'));" >/dev/null 2>&1; do
        COUNT=$((COUNT + 1))
        if [ $COUNT -ge $MAX_TRIES ]; then
            echo "Tiempo de espera agotado conectando a MySQL."
            break
        fi
        sleep 2
    done
    echo "Servidor de Base de Datos MySQL conectado exitosamente."
fi

# Ejecutar migraciones y seeders solo desde el nodo primario para evitar colisiones
if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    echo "Ejecutando migraciones y seeders iniciales en MySQL..."
    php artisan migrate --force --no-interaction
    php artisan db:seed --force --no-interaction
fi

php artisan config:clear
php artisan view:clear

echo "Servidor de aplicaciones listo en puerto 8000 (Nodo: ${APP_NODE_NAME:-$(hostname)})"
exec php artisan serve --host=0.0.0.0 --port=8000
