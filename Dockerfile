FROM php:8.2-apache

# Install MySQLi extension for MariaDB / MySQL connectivity
RUN docker-php-ext-install mysqli \
    && docker-php-ext-enable mysqli \
    && a2enmod rewrite

# Allow .htaccess overrides inside /var/www/html so config/, includes/, database/ stay protected
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . /var/www/html

EXPOSE 80
