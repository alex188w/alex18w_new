#!/bin/bash

set -e

echo "🚿 Запускаем безопасную очистку системы..."

# Очистка кэша пакетов и мусора npm
echo "🧹 Чистим npm..."
rm -rf /root/.npm/_cacache
rm -rf /root/.npm/_logs
rm -rf /root/.cache/npm

# Очистка кешей Laravel
echo "🧹 Laravel: чистим кеши..."
cd /var/www/main
php artisan view:clear
php artisan route:clear
php artisan config:clear
php artisan cache:clear

# Очистка журналов
echo "🧾 Очищаем systemd и старые логи..."
journalctl --vacuum-time=3d
find /var/log -type f -name "*.log" -mtime +3 -exec truncate -s 0 {} \;

# Очистка временных файлов и кэшей
echo "🗑 Очищаем временные файлы и кэши..."
rm -rf /tmp/*
rm -rf /var/tmp/*
apt clean

# Очистка неиспользуемых пакетов
echo "📦 Удаляем неиспользуемые пакеты..."
apt autoremove -y

echo "✅ Очистка завершена!"
df -h | grep -E '^Filesystem|/dev/vda1'
