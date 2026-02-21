# 1. Этап сборки
FROM php:8.2-cli-bullseye AS build

WORKDIR /app

# Установим Node.js и npm
RUN apt-get update && apt-get install -y curl gnupg && \
    curl -fsSL https://deb.nodesource.com/setup_20.x | bash - && \
    apt-get install -y nodejs \
    libpng-dev libjpeg-dev libonig-dev libxml2-dev \
    zip unzip libzip-dev git curl \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

COPY . .

# Установим composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Ставим зависимости PHP
RUN composer install --no-dev --optimize-autoloader

# Ставим зависимости фронта и билдим
RUN npm install && npm run build

# 2. Этап Production
FROM php:8.2-fpm

WORKDIR /var/www

# Установка расширений PHP
RUN apt-get update && apt-get install -y \
    libpng-dev libjpeg-dev libonig-dev libxml2-dev zip unzip curl git npm \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Копируем проект
COPY --from=build /app /var/www

# Копируем скрипт деплоя
#COPY deploy.sh /var/www/deploy.sh
#RUN chmod +x /var/www/deploy.sh

# Права на storage и bootstrap/cache
RUN chown -R www-data:www-data /var/www && \
    chmod -R 755 /var/www/storage /var/www/bootstrap/cache

EXPOSE 9000

# Запуск деплоя и php-fpm
#CMD ["/var/www/deploy.sh"]

#ENTRYPOINT ["/var/www/deploy.sh"]
CMD ["php-fpm"]