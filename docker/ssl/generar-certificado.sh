#!/usr/bin/env bash
# Script para generar Certificado Digital SSL/TLS X.509 RSA-2048 para el Balanceador de Cargas Nginx
openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
    -keyout docker/ssl/sige-empresarial.key \
    -out docker/ssl/sige-empresarial.crt \
    -subj "/C=MX/ST=Coahuila/L=Ramos Arizpe/O=Universidad Tecnologica de Coahuila/OU=Ingenieria en Desarrollo de Software/CN=sige-empresarial.com" \
    -addext "subjectAltName=DNS:sige-empresarial.com,DNS:www.sige-empresarial.com,DNS:localhost,IP:127.0.0.1"
