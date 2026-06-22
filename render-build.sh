#!/usr/bin/env bash
set -o errexit

composer install --no-dev --optimize-autoloader
chmod -R 775 storage bootstrap/cache
