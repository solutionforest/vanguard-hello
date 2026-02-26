FROM php:8.3-cli-alpine

COPY index.php /app/index.php

EXPOSE 80

CMD ["php", "-S", "0.0.0.0:80", "/app/index.php"]
