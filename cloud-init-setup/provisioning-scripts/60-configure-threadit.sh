#!/usr/bin/env bash
set -euo pipefail

app_root="/var/www/threadit"
schema_file="${app_root}/sql/Threadit.sql"
secret_file="/etc/threadit/db-password"
schema_marker="/var/lib/threadit/schema-installed"
php_version="$(php -r 'echo PHP_MAJOR_VERSION, ".", PHP_MINOR_VERSION;')"
php_fpm_pool="/etc/php/${php_version}/fpm/pool.d/www.conf"

if [ ! -r "$schema_file" ]; then
  echo "ThreadIt schema not found at ${schema_file}" >&2
  exit 1
fi

install -d -o root -g www-data -m 0750 /etc/threadit
if [ ! -s "$secret_file" ]; then
  umask 077
  openssl rand -hex 32 > "$secret_file"
fi
chown root:www-data "$secret_file"
chmod 0640 "$secret_file"
db_password="$(cat "$secret_file")"

if [ ! -f "$php_fpm_pool" ]; then
  echo "PHP-FPM pool configuration not found at ${php_fpm_pool}" >&2
  exit 1
fi

sed -i \
  -e '/^env\[THREADIT_DB_HOST\][[:space:]]*=/d' \
  -e '/^env\[THREADIT_DB_USER\][[:space:]]*=/d' \
  -e '/^env\[THREADIT_DB_PASSWORD\][[:space:]]*=/d' \
  -e '/^env\[THREADIT_DB_NAME\][[:space:]]*=/d' \
  -e '/^env\[THREADIT_REDIS_HOST\][[:space:]]*=/d' \
  -e '/^env\[THREADIT_REDIS_PORT\][[:space:]]*=/d' \
  "$php_fpm_pool"
cat >> "$php_fpm_pool" <<EOF
env[THREADIT_DB_HOST] = 127.0.0.1
env[THREADIT_DB_USER] = threadit_app
env[THREADIT_DB_PASSWORD] = ${db_password}
env[THREADIT_DB_NAME] = threadit
env[THREADIT_REDIS_HOST] = 127.0.0.1
env[THREADIT_REDIS_PORT] = 6379
EOF
chown root:root "$php_fpm_pool"
chmod 0600 "$php_fpm_pool"

mysql --protocol=socket --user=root <<SQL
CREATE DATABASE IF NOT EXISTS threadit
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'threadit_app'@'127.0.0.1'
  IDENTIFIED BY '${db_password}';
ALTER USER 'threadit_app'@'127.0.0.1'
  IDENTIFIED BY '${db_password}';
GRANT SELECT, INSERT, UPDATE, DELETE ON threadit.*
  TO 'threadit_app'@'127.0.0.1';
SQL

install -d -o root -g root -m 0755 /var/lib/threadit
if [ ! -f "$schema_marker" ]; then
  mysql --protocol=socket --user=root < "$schema_file"
  touch "$schema_marker"
fi

systemctl restart "php${php_version}-fpm"
