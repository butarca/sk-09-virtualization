# cloud-init stack

This document covers only what differs in the cloud-init version. The services,
request flow, provisioning scripts `00`–`70`, credentials, and application are
described in [vagrant-setup/STACK-DESCRIPTION.md](../vagrant-setup/STACK-DESCRIPTION.md)
and [vagrant-setup/ThreadIt/APP-DESCRIPTION.md](../vagrant-setup/ThreadIt/APP-DESCRIPTION.md).

## VM creation and source mount

[cloud-init.yaml](cloud-init.yaml) is passed to Multipass:

```sh
multipass launch 24.04 --name threadit --memory 4G --cpus 2 \
  --cloud-init cloud-init-setup/cloud-init.yaml &
multipass mount "<full path to sk-09-virtualization>" threadit:/opt/sk-09
wait
```

The repository is mounted at `/opt/sk-09`. `launch --mount` is applied only
after cloud-init ends, so the mount is a separate command and
`runcmd` waits up to 300 seconds for
`/opt/sk-09/cloud-init-setup/provisioning-scripts/60-configure-threadit.sh`.
The repository is private, so the VM does not clone it.

## Provisioning

`runcmd` runs as one POSIX `sh` script:

1. Waits for the mount, then checks that script 60 exists.
2. Creates `/var/www` and links `/var/www/threadit` to `/opt/sk-09/vagrant-setup/ThreadIt`.
3. Runs every script in `cloud-init-setup/provisioning-scripts/` in name order with `bash`.

Scripts `00`–`70` are copies of the Vagrant scripts. Cloud-init runs the sequence once, on first boot.

## Script 70: security

`70-security.sh` adds:

- **ufw:** deny incoming, allow outgoing, allow `OpenSSH`, `80/tcp`, `443/tcp`.
- **HTTPS:** self-signed certificate (`openssl req -x509`, 365 days) in
  `/etc/ssl/threadit/`. Port 80 redirects to 443, and the proxy terminates TLS on 443.
- **Redis password:** generated in `/etc/threadit/redis-password` (mode `0640`,
  group `www-data`), set with `requirepass`, and passed to PHP-FPM as
  `THREADIT_REDIS_PASSWORD`.

## Differences from Vagrant

- Created with Multipass. Resources are set on the `multipass launch` command.
- Repository comes from Multipass `--mount`, not a Vagrant synced folder. No `dmode`/`fmode`.
- Address from DHCP. Use `multipass info threadit`.
- Runs once. To provision again, delete and recreate the VM.

## Checking

```sh
multipass exec threadit -- cloud-init status --long
multipass exec threadit -- systemctl is-active nginx nginx-web mariadb redis-server php8.3-fpm
multipass exec threadit -- sudo ufw status
multipass info threadit
```
