FROM php:7.4-fpm
RUN docker-php-ext-install mysqli pdo pdo_mysql
RUN docker-php-ext-enable mysqli pdo pdo_mysql

FROM nginx
COPY ./default.conf /etc/nginx/conf.d/default.conf