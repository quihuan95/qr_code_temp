FROM php:7.4-apache-buster

COPY my-apache2.conf /etc/apache2/apach2.conf
RUN a2enmod rewrite

RUN docker-php-ext-install mysqli pdo pdo_mysql && docker-php-ext-enable mysqli pdo pdo_mysql
RUN apt-get update && apt-get upgrade -y

# Cài đặt phần mở rộng GD và các thư viện hỗ trợ (libpng, libjpeg, libfreetype)
RUN sed -i 's|deb.debian.org|archive.debian.org|g' /etc/apt/sources.list && \
    sed -i '/security/d' /etc/apt/sources.list && \
    apt-get update && \
    apt-get install -y --allow-unauthenticated --fix-missing \
    libpng-dev libjpeg-dev libfreetype6-dev zlib1g-dev && \
    docker-php-ext-configure gd --with-freetype-dir=/usr/include/ --with-jpeg-dir=/usr/include/ && \
    docker-php-ext-install -j$(nproc) gd

# Cập nhật hệ thống
RUN apt-get update && apt-get upgrade -y libzip-dev zip unzip git && docker-php-ext-install zip

# Cài đặt Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Thiết lập quyền root cho Composer (tạm thời)
ENV COMPOSER_ALLOW_SUPERUSER=1

# Cài đặt gói phụ thuộc PHP bằng Composer (nếu có)
#COPY composer.json composer.lock /var/www/html/

RUN /usr/local/bin/composer install --no-dev --optimize-autoloader --working-dir=/var/www/html
