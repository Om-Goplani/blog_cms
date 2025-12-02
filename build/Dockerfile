# Base Image For FPM
FROM php:8.2-fpm

# Set Working Directory 
WORKDIR /var/www

# Installing System Dependencies
# build essential - needed to compile php extensions
RUN apt-get update && apt-get install -y nano \
    libfreetype6-dev libjpeg62-turbo-dev libpng-dev \
    libzip-dev \
    libonig-dev \
    libicu-dev \
    libxml2-dev \
    zip unzip \
    nodejs npm

RUN apt-get clean && rm -rf /var/lib/apt/lists/* 

# Install Extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql mbstring intl zip exif pcntl
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
  && docker-php-ext-install -j$(nproc) gd \
  && docker-php-source delete


COPY composer.lock composer.json ./

# Copy Composer Image from the oficial Compose Image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN composer install --no-scripts --no-interaction

# Copy Everything from Local to Container
COPY . .

# RUN dump-autoload to load class files
RUN composer dump-autoload

# Storage Link
RUN php artisan storage:link

#Setting Persmissions for PHP-FPM 
RUN chown -R www-data:www-data /var/www && chmod -R 755 /var/www
 




COPY build/app-entrypoint.bash /usr/local/bin/app-entrypoint.bash
RUN chmod +x /usr/local/bin/app-entrypoint.bash

ENTRYPOINT build/app-entrypoint.bash



