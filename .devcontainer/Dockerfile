FROM php:8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends git sudo \
    && docker-php-ext-install mysqli pdo pdo_mysql \
    && a2enmod substitute headers \
    && useradd -m -u 1000 -s /bin/bash vscode \
    && echo "vscode ALL=(ALL) NOPASSWD:ALL" > /etc/sudoers.d/vscode \
    && chmod 0440 /etc/sudoers.d/vscode \
    && sed -i 's|DocumentRoot /var/www/html|DocumentRoot /workspaces/Egzaminy|g' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's|export APACHE_RUN_USER=www-data|export APACHE_RUN_USER=vscode|g; s|export APACHE_RUN_GROUP=www-data|export APACHE_RUN_GROUP=vscode|g' /etc/apache2/envvars \
    && rm -rf /var/lib/apt/lists/*

COPY php.ini /usr/local/etc/php/conf.d/inf03.ini
COPY livereload.php /usr/local/share/livereload/livereload.php
COPY livereload.conf /etc/apache2/conf-available/livereload.conf
RUN a2enconf livereload

RUN printf '#!/bin/sh\ndocker compose -f /workspaces/Egzaminy/.devcontainer/docker-compose.yml up -d gimp\necho "GIMP uruchomiony. Otwórz port 3000 w zakładce Ports (Open in Browser)."\n' > /usr/local/bin/gimp-on \
    && printf '#!/bin/sh\ndocker compose -f /workspaces/Egzaminy/.devcontainer/docker-compose.yml stop gimp\necho "GIMP zatrzymany."\n' > /usr/local/bin/gimp-off \
    && chmod +x /usr/local/bin/gimp-on /usr/local/bin/gimp-off
