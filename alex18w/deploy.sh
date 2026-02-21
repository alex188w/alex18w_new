#!/bin/bash
set -e

echo "🚀 Запуск деплоя внутри контейнера..."



if [ ! -d vendor ]; then
  echo "📦 Установка Composer-зависимостей..."
  composer install --no-dev --optimize-autoloader
fi

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

echo "🧹 Кэширование конфигураций..."
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:clear

echo "🗃 Применение миграций..."
php artisan migrate --force
npm run build

echo "✅ Контейнер готов к работе!"

exec "$@"