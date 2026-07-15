FROM php:7.4-apache

RUN docker-php-ext-install mysqli \
    && a2enmod rewrite

RUN { \
        echo "ServerName localhost"; \
        echo "<Directory /var/www/html>"; \
        echo "    AllowOverride All"; \
        echo "    Require all granted"; \
        echo "</Directory>"; \
    } > /etc/apache2/conf-available/gabflow.conf \
    && a2enconf gabflow

WORKDIR /var/www/html

COPY . /var/www/html/

RUN mkdir -p application/cache application/logs \
    && chown -R www-data:www-data /var/www/html
