#!/bin/sh
set -e

echo "Waiting for database..."
until php -r 'try { new PDO("mysql:host=".getenv("DB_HOST").";dbname=".getenv("DB_NAME"), getenv("DB_USER"), getenv("DB_PASSWORD")); } catch (Throwable $e) { exit(1); }'; do
  sleep 2
done

php yii migrate --interactive=0

exec docker-php-entrypoint "$@"
