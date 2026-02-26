FROM php:8.3-apache

COPY index.php /var/www/html/index.php

RUN echo "RewriteEngine On\nRewriteCond %{REQUEST_URI} ^/health$\nRewriteRule .* /index.php [L]" \
    > /etc/apache2/conf-available/rewrite.conf && \
    a2enmod rewrite && \
    a2enconf rewrite

EXPOSE 80
