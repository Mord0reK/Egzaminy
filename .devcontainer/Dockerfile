FROM php:8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends git \
    && docker-php-ext-install mysqli pdo pdo_mysql \
    && a2enmod substitute headers \
    && mkdir -p /home/www-data \
    && usermod -d /home/www-data -s /bin/bash www-data \
    && chown -R www-data:www-data /home/www-data \
    && rm -rf /var/lib/apt/lists/*

COPY php.ini /usr/local/etc/php/conf.d/inf03.ini
COPY livereload.php /usr/local/share/livereload/livereload.php
COPY livereload.conf /etc/apache2/conf-available/livereload.conf
RUN a2enconf livereload

RUN printf '#!/bin/sh\ndocker compose -f /var/www/html/.devcontainer/docker-compose.yml up -d gimp\necho "GIMP uruchomiony. Otwórz port 3000 w zakładce Ports (Open in Browser)."\n' > /usr/local/bin/gimp-on \
    && printf '#!/bin/sh\ndocker compose -f /var/www/html/.devcontainer/docker-compose.yml stop gimp\necho "GIMP zatrzymany."\n' > /usr/local/bin/gimp-off \
    && chmod +x /usr/local/bin/gimp-on /usr/local/bin/gimp-off
