FROM php:8.3-cli-alpine

LABEL maintainer="Diego Abdiel Cedillo Velazquez <diego.cedillo@utc.edu.mx>"
LABEL project="SIGE - Sistema Integral de Gestion Empresarial (Unidad 4)"

# Instalar dependencias del sistema y extensiones de PHP requeridas por Laravel y DomPDF
RUN apk add --no-cache \
    bash \
    curl \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    icu-dev \
    oniguruma-dev \
    mysql-client \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mysqli \
        mbstring \
        zip \
        exif \
        pcntl \
        bcmath \
        gd \
        intl \
        opcache

# Copiar Composer oficial
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copiar archivos de dependencias e instalar paquetes de produccion
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-scripts --no-interaction

# Copiar codigo fuente de la aplicacion SIGE
COPY . .

# Configurar permisos de almacenamiento y cache de Laravel
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache \
    && chmod +x docker/entrypoint.sh

EXPOSE 8000

ENTRYPOINT ["/bin/bash", "/var/www/html/docker/entrypoint.sh"]
