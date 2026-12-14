FROM php:8.5-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev unzip \
    && docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY docker/vhost.conf /etc/apache2/sites-available/000-default.conf

RUN printf 'upload_max_filesize=8M\npost_max_size=8M\ndate.timezone=Asia/Bangkok\n' > /usr/local/etc/php/conf.d/complain.ini \
    && printf '%s\n' \
        '#!/bin/bash' \
        'set -e' \
        'cd /var/www/html' \
        'mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs storage/app/public/complaints bootstrap/cache' \
        'chmod -R 777 storage bootstrap/cache' \
        'php artisan storage:link || true' \
        'exec apache2-foreground' \
        > /usr/local/bin/start-laravel \
    && chmod +x /usr/local/bin/start-laravel

WORKDIR /var/www/html

EXPOSE 80

CMD ["/usr/local/bin/start-laravel"]
