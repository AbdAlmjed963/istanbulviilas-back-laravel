FROM php:8.2-apache

# تثبيت الإضافات المطلوبة
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libzip-dev \
    unzip \
    zip \
    && docker-php-ext-install pdo pdo_pgsql zip

# إعداد Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# نسخ ملفات Laravel
COPY . /var/www/html

# إعداد صلاحيات
RUN chown -R www-data:www-data /var/www/html