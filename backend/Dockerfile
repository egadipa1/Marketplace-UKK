# Gunakan image PHP 8.3 FPM
FROM php:8.3-fpm

# Install dependensi sistem dan ekstensi PHP
RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libzip-dev zip curl && \
    docker-php-ext-install pdo pdo_pgsql zip

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Atur direktori kerja
WORKDIR /var/www/html

# Salin file Laravel ke dalam container
COPY . .

# Install dependency Laravel
RUN composer install --no-interaction --no-scripts --no-autoloader
RUN composer dump-autoload --optimize

# Berikan permission agar Laravel bisa menulis ke storage & bootstrap
RUN chown -R www-data:www-data storage bootstrap/cache

# Buat symlink storage
RUN php artisan storage:link

EXPOSE 9000

# Development command
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]

# Run untuk menjalankan PHP-FPM
# CMD ["php-fpm"]
