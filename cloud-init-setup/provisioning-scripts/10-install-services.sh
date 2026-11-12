#!/usr/bin/env bash
set -euo pipefail

export DEBIAN_FRONTEND=noninteractive

apt-get install -y \
  nginx \
  mariadb-server \
  redis-server \
  php-fpm \
  php-mysql \
  php-redis

php_version="$(php -r 'echo PHP_MAJOR_VERSION, ".", PHP_MINOR_VERSION;')"
systemctl enable --now "php${php_version}-fpm"
