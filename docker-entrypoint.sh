#!/bin/bash
set -e

# If Render provides a PORT environment variable, update Apache config
if [ -n "$PORT" ]; then
  sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf || true
  sed -i "s/<VirtualHost \*:80>/<VirtualHost \*:${PORT}>/g" /etc/apache2/sites-enabled/000-default.conf || true
fi

exec docker-php-entrypoint apache2-foreground