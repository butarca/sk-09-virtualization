#!/usr/bin/env bash
set -euo pipefail

export DEBIAN_FRONTEND=noninteractive

apt-get install -y ufw openssl

ufw default deny incoming
ufw default allow outgoing
ufw allow OpenSSH
ufw allow 80/tcp
ufw allow 443/tcp
ufw --force enable

cert_dir=/etc/ssl/threadit
install -d -m 0755 "$cert_dir"
if [ ! -s "$cert_dir/threadit.crt" ]; then
  openssl req -x509 -newkey rsa:2048 -nodes -days 365 \
    -subj "/CN=ThreadIt" \
    -keyout "$cert_dir/threadit.key" -out "$cert_dir/threadit.crt"
  chmod 0600 "$cert_dir/threadit.key"
fi

cat > /etc/nginx/sites-available/threadit-proxy <<'EOF'
server {
    listen 80 default_server;
    listen [::]:80 default_server;
    server_name _;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl default_server;
    listen [::]:443 ssl default_server;
    server_name _;

    ssl_certificate /etc/ssl/threadit/threadit.crt;
    ssl_certificate_key /etc/ssl/threadit/threadit.key;
    ssl_protocols TLSv1.2 TLSv1.3;

    location / {
        proxy_pass http://127.0.0.1:8080;
        proxy_http_version 1.1;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}
EOF

nginx -t
systemctl reload nginx

redis_secret=/etc/threadit/redis-password
if [ ! -s "$redis_secret" ]; then
  umask 077
  openssl rand -hex 32 > "$redis_secret"
fi
chown root:www-data "$redis_secret"
chmod 0640 "$redis_secret"
redis_password="$(cat "$redis_secret")"

sed -i '/^requirepass /d' /etc/redis/threadit.conf
echo "requirepass ${redis_password}" >> /etc/redis/threadit.conf
systemctl restart redis-server

php_version="$(php -r 'echo PHP_MAJOR_VERSION, ".", PHP_MINOR_VERSION;')"
pool="/etc/php/${php_version}/fpm/pool.d/www.conf"
sed -i '/^env\[THREADIT_REDIS_PASSWORD\]/d' "$pool"
echo "env[THREADIT_REDIS_PASSWORD] = ${redis_password}" >> "$pool"
systemctl restart "php${php_version}-fpm"
