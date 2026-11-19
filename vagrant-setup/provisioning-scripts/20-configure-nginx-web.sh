#!/usr/bin/env bash
set -euo pipefail

php_version="$(php -r 'echo PHP_MAJOR_VERSION, ".", PHP_MINOR_VERSION;')"
php_fpm_socket="/run/php/php${php_version}-fpm.sock"

install -d -o www-data -g adm /var/log/nginx-web
install -d /etc/nginx-web

cat > /etc/nginx-web/nginx.conf <<EOF
user www-data;
worker_processes auto;
pid /run/nginx-web.pid;
error_log /var/log/nginx-web/error.log;

events {
    worker_connections 1024;
}

http {
    include /etc/nginx/mime.types;
    default_type application/octet-stream;
    access_log /var/log/nginx-web/access.log;
    # sendfile fails on VirtualBox shared folders (vboxsf), static files come back empty
    sendfile off;
    keepalive_timeout 65;

    server {
        listen 127.0.0.1:8080;
        server_name localhost;
        root /var/www/threadit/code;
        index index.php index.html;

        location / {
            try_files \$uri \$uri/ @threadit;
        }

        location @threadit {
            rewrite ^/(.*)$ /index.php/\$1 last;
        }

        location ~ ^/index\\.php(?:/|$) {
            fastcgi_split_path_info ^(.+\\.php)(/.*)$;
            include /etc/nginx/fastcgi_params;
            fastcgi_param SCRIPT_FILENAME \$document_root\$fastcgi_script_name;
            fastcgi_param PATH_INFO \$fastcgi_path_info;
            fastcgi_pass unix:${php_fpm_socket};
        }

        location ~ \\.php {
            return 404;
        }

        location ~ /\\. {
            deny all;
        }
    }
}
EOF

cat > /etc/systemd/system/nginx-web.service <<'EOF'
[Unit]
Description=Separate Nginx web-server instance
After=network.target

[Service]
Type=forking
PIDFile=/run/nginx-web.pid
ExecStartPre=/usr/sbin/nginx -t -c /etc/nginx-web/nginx.conf
ExecStart=/usr/sbin/nginx -c /etc/nginx-web/nginx.conf
ExecReload=/usr/sbin/nginx -s reload -c /etc/nginx-web/nginx.conf
ExecStop=/usr/sbin/nginx -s quit -c /etc/nginx-web/nginx.conf

[Install]
WantedBy=multi-user.target
EOF

nginx -t -c /etc/nginx-web/nginx.conf
systemctl daemon-reload
systemctl enable --now nginx-web
systemctl restart nginx-web
