FROM php:7.4-apache

COPY my-apache2.conf /etc/apache2/apach2.conf
RUN a2enmod rewrite

RUN docker-php-ext-install mysqli pdo pdo_mysql && docker-php-ext-enable mysqli pdo pdo_mysql
RUN apt-get update && apt-get upgrade -y

# RUN echo "nameserver 8.8.8.8\nnameserver 1.1.1.1" > /etc/resolv.conf && \
#     apt-get update && \
#     apt-get install -y libpng-dev libjpeg-dev libfreetype6-dev && \
#     docker-php-ext-configure gd --with-freetype --with-jpeg && \
#     docker-php-ext-install gd
# RUN apt-get update && \
#     apt-get install -y libpng-dev libjpeg-dev libfreetype6-dev && \
#     docker-php-ext-configure gd --with-freetype --with-jpeg && \
#     docker-php-ext-install gd
# Cài đặt phần mở rộng GD và các thư viện hỗ trợ (libpng, libjpeg, libfreetype)
# RUN apt-get update && \
#     apt-get install -y libpng-dev libjpeg-dev libfreetype6-dev && \
#     docker-php-ext-configure gd --with-freetype --with-jpeg && \
#     docker-php-ext-install -j$(nproc) gd

# Cài đặt Composer
# RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# # Thiết lập quyền root cho Composer (tạm thời)
# ENV COMPOSER_ALLOW_SUPERUSER=1

# # Cài đặt gói phụ thuộc PHP bằng Composer (nếu có)
# #COPY composer.json composer.lock /var/www/html/

# RUN /usr/local/bin/composer install --no-dev --optimize-autoloader --working-dir=/var/www/html
