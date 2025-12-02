#!/bin/bash

echo "Setting Permissions" 
chown -R www-data:www-data storage bootstrap/cache public
chmod -R 775 storage bootstrap/cache
find storage bootstrap/cache -type f -exec chmod 664 {} \;

echo "Starting php-fpm"
php-fpm -y /usr/local/etc/php-fpm.conf -R
