FROM php:8.2-apache
RUN docker-php-ext-install pdo_mysql && a2enmod rewrite
WORKDIR /var/www/app
COPY . /var/www/app
RUN cp config/config.example.php config/config.php && chown -R www-data:www-data /var/www/app
ENV APACHE_DOCUMENT_ROOT=/var/www/app/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/000-default.conf && sed -ri 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf
EXPOSE 80
