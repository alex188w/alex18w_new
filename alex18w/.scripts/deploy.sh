#!/bin/bash

set -e

echo "🚀 Начало деплоя..."

cd /var/www/main

# Настройка прав
#echo "🔐 Настройка прав на файлы и директории..."
#sudo chown -R root:root .
#sudo chown -R www-data:www-data storage bootstrap/cache
#sudo find . -type f -exec chmod 644 {} \;
#sudo find . -type d -exec chmod 755 {} \;
#sudo chmod -R 775 storage bootstrap/cache
#sudo chmod 600 .env artisan
#sudo chown root:root .env artisan

#chmod +x node_modules/.bin/vite
#chmod +x /var/www/main/node_modules/@esbuild/linux-x64/bin/esbuild

#sudo chown -R www-data:www-data storage bootstrap/cache
#sudo chmod -R 775 storage bootstrap/cache

#find . -type f -name "deploy.sh" -exec chmod 700 {} \;

# Временно выключаем приложение (режим обслуживания)
php artisan down || true

# Загружаем последнюю версию из ветки main
# echo "📥 Получаем изменения из git..."
# git pull origin main

# Устанавливаем зависимости PHP
echo "📦 Устанавливаем зависимости (Composer)..."
composer install --no-interaction --prefer-dist --optimize-autoloader

# Очищаем и кэшируем конфигурации
echo "🧹 Очистка и оптимизация..."
php artisan clear-compiled
php artisan view:clear
php artisan config:clear
php artisan route:clear
php artisan event:clear
php artisan optimize
php artisan config:cache
php artisan route:cache

# Собираем фронтенд
echo "🧱 Собираем фронтенд (npm run build)..."
# npm install
npm run build

# Применяем миграции без потери данных
echo "🗃 Применяем миграции..."
php artisan migrate --force

# Генерируем ключ (на случай первого запуска)
php artisan key:generate --ansi

# Возвращаем приложение в рабочий режим
php artisan up

echo "✅ Деплой завершён!"

