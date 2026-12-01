# PHP 7.4 + Apache, matching the (assumed) production runtime.
FROM axllent/mailpit:v1.21 AS mailpit

FROM php:7.4-apache

# php:7.4 is based on Debian bullseye, which now lives on archive.debian.org
RUN sed -i 's|deb.debian.org|archive.debian.org|g; /bullseye-updates/d' /etc/apt/sources.list \
    && apt-get update \
    && apt-get install -y --no-install-recommends git unzip libzip-dev libcurl4-openssl-dev \
    && docker-php-ext-install zip \
    && a2enmod rewrite headers \
    && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Mailpit binary used as a local "sendmail" so PHPMailer::isSendmail() delivers to the mailpit service.
COPY --from=mailpit /mailpit /usr/local/bin/mailpit
RUN printf '#!/bin/sh\nexec /usr/local/bin/mailpit sendmail -S mailpit:1025 "$@"\n' > /usr/sbin/sendmail \
    && chmod +x /usr/sbin/sendmail

COPY php.ini /usr/local/etc/php/conf.d/zz-local.ini
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www/html
ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]
