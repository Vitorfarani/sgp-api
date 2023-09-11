FROM php:7.4-apache

RUN apt-get update && apt-get -y install git

RUN php -r "copy('http://getcomposer.org/installer', 'composer-setup.php');" && \
php composer-setup.php --install-dir=/usr/bin --filename=composer && \
php -r "unlink('composer-setup.php');"

COPY . /var/www
WORKDIR /var/www

RUN docker-php-ext-install pdo pdo_mysql
RUN pecl install -o -f xdebug-3.1.5 && docker-php-ext-enable xdebug

COPY ./php.ini /usr/local/etc/php/
COPY ./000-default.conf /etc/apache2/sites-available/000-default.conf
