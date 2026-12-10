#!/usr/bin/env bash
set -euo pipefail

APP_ROOT="/home/site/wwwroot"
NGINX_SITE_CONFIG="${NGINX_SITE_CONFIG:-/etc/nginx/sites-available/default}"

cd "$APP_ROOT"

if [[ ! -f "$NGINX_SITE_CONFIG" ]]; then
    echo "Nginx site configuration not found: $NGINX_SITE_CONFIG" >&2
    exit 1
fi

if [[ ! -f artisan ]]; then
    echo "Laravel artisan file not found under $APP_ROOT" >&2
    exit 1
fi

sed -i '0,/^[[:space:]]*root[[:space:]][^;]*;/s#^[[:space:]]*root[[:space:]][^;]*;#    root /home/site/wwwroot/public;#' "$NGINX_SITE_CONFIG"
sed -i 's#try_files \$uri \$uri/ =404;#try_files $uri $uri/ /index.php?$query_string;#' "$NGINX_SITE_CONFIG"

if ! grep -Fq 'root /home/site/wwwroot/public;' "$NGINX_SITE_CONFIG"; then
    echo "Could not set the Nginx document root in $NGINX_SITE_CONFIG" >&2
    exit 1
fi

if ! grep -Fq 'try_files $uri $uri/ /index.php?$query_string;' "$NGINX_SITE_CONFIG"; then
    echo "Nginx config is missing Laravel's front-controller try_files rule" >&2
    exit 1
fi

php artisan migrate --force
php artisan config:cache

nginx -t
service nginx reload
