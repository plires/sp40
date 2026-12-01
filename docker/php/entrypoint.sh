#!/bin/sh
set -e

# Install PHP dependencies on first run (vendor/ is gitignored).
if [ ! -f vendor/autoload.php ]; then
  composer install --no-interaction --prefer-dist
fi

# Anti-spam JSON logs must be writable by Apache.
mkdir -p spam_logs
chown -R www-data:www-data spam_logs

exec docker-php-entrypoint "$@"
