#!/bin/sh
set -e

PORT="${PORT:-10000}"
sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

BASE_URL="${APP_BASE_URL:-http://localhost:${PORT}/}"
case "$BASE_URL" in
  */) ;;
  *) BASE_URL="${BASE_URL}/" ;;
esac

cat > /var/www/html/.env <<EOF
CI_ENVIRONMENT = ${CI_ENVIRONMENT:-production}

app.baseURL = '${BASE_URL}'

database.default.hostname = ${DB_HOST:-localhost}
database.default.database = ${DB_NAME:-aabw}
database.default.username = ${DB_USER:-root}
database.default.password = '${DB_PASSWORD:-}'
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = ${DB_PORT:-3306}
database.default.encrypt = ${DB_ENCRYPT:-false}
EOF

chown www-data:www-data /var/www/html/.env

exec apache2-foreground
