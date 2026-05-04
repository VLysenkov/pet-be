#!/usr/bin/env sh
set -eu

if [ -f composer.json ] && [ ! -d vendor ]; then
  composer install --no-interaction --prefer-dist
fi

if [ -f .env.example ] && [ ! -f .env ]; then
  cp .env.example .env
fi

if [ -f artisan ]; then
  php artisan key:generate --force || true
  php artisan migrate --force || true
fi

mkdir -p storage/logs storage/framework/sessions storage/framework/views storage/framework/cache/data bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache 2>/dev/null || true

exec php-fpm
