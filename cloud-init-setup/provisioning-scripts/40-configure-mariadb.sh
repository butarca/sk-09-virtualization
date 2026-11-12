#!/usr/bin/env bash
set -euo pipefail

install -d /etc/mysql/mariadb.conf.d
cat > /etc/mysql/mariadb.conf.d/60-threadit.cnf <<'EOF'
[mysqld]
bind-address = 127.0.0.1
EOF

systemctl enable --now mariadb
systemctl restart mariadb
