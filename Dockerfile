FROM serversideup/php:8.3-fpm-nginx

# Override webroot — our app lives at /var/www/html, not /var/www/html/public
ENV NGINX_WEBROOT="/var/www/html"

COPY --chown=www-data:www-data index.php /var/www/html/index.php

EXPOSE 8080
