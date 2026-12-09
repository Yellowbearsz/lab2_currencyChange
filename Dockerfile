FROM php:8.4-apache

RUN sed -i 's/^Listen 80$/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf

COPY --chmod=0644 lab02.php /var/www/html/lab02.php
RUN php -l /var/www/html/lab02.php \
    && cp /var/www/html/lab02.php /var/www/html/index.php \
    && apache2ctl configtest

EXPOSE 10000
