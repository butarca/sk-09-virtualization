#!/usr/bin/env bash
set -euo pipefail

cat > /etc/redis/threadit.conf <<'EOF'
bind 127.0.0.1 ::1
protected-mode yes
EOF

if ! grep -Fxq 'include /etc/redis/threadit.conf' /etc/redis/redis.conf; then
  printf '\ninclude /etc/redis/threadit.conf\n' >> /etc/redis/redis.conf
fi

systemctl enable --now redis-server
systemctl restart redis-server
