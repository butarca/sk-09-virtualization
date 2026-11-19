# Vagrant application stack

This document describes the services and provisioning that make up the
ThreadIt development stack. ThreadIt's application architecture and its use of
PHP-FPM, MariaDB, Redis, and request routing are described separately in
[ThreadIt/APP-DESCRIPTION.md](ThreadIt/APP-DESCRIPTION.md).

## VM and source mount

The [Vagrantfile](Vagrantfile) provisions one Ubuntu 24.04 VM using
`bento/ubuntu-24.04`. The VM is named `ThreadIt`, receives the private address
`192.168.56.10`, and is configured with 4 GB of memory and two CPUs under
VirtualBox.

The host directory `vagrant-setup/ThreadIt` is mounted at
`/var/www/threadit` in the guest. Source changes on the host are therefore
available to the web server without cloning or copying the repository during
provisioning. The `code/` directory is the web document root; the sibling
`sql/` directory is not served directly.

## Services and request flow

All services run inside the same VM:

```text
Browser
  -> front Nginx (VM ports 80 and 443, TLS)
  -> web Nginx (127.0.0.1:8080)
  -> PHP-FPM (Unix socket)
  -> MariaDB (127.0.0.1:3306) and Redis (127.0.0.1:6379)
```

- **Front Nginx** is the regular system service. It redirects port 80 to 443,
  terminates TLS on port 443 and proxies requests to the second Nginx instance.
- **Web Nginx** is a separate systemd service with its own configuration,
  process ID, and logs. It listens only on `127.0.0.1:8080`, serves files from
  `/var/www/threadit/code`, and forwards PHP front-controller requests to
  PHP-FPM.
- **PHP-FPM** runs the PHP workers and communicates with web Nginx over a
  version-specific Unix socket such as `/run/php/php8.3-fpm.sock`.
- **MariaDB** stores application data. It binds to loopback, so the app
  accesses it locally rather than exposing the database port to the host.
- **Redis** is a local cache service bound to loopback with protected mode
  and a generated password. The browser does not connect directly to Redis or MariaDB.

The VM's private address makes the web service available to the host at
`https://192.168.56.10`. The database and Redis listeners remain local to the
guest.

## Provisioning sequence

Vagrant invokes the shell scripts in this order:

1. `provisioning-scripts/00-base.sh` updates apt package metadata.
2. `provisioning-scripts/10-install-services.sh` installs Nginx, MariaDB,
   Redis, PHP-FPM, and the PHP MySQL and Redis extensions; it enables the
   version-specific PHP-FPM service.
3. `provisioning-scripts/20-configure-nginx-web.sh` writes the private,
   application-facing Nginx instance and its systemd service.
4. `provisioning-scripts/30-configure-nginx-proxy.sh` configures the public
   Nginx service to proxy to the web instance on port 8080.
5. `provisioning-scripts/40-configure-mariadb.sh` binds MariaDB to localhost
   and enables the service.
6. `provisioning-scripts/50-configure-redis.sh` binds Redis to localhost,
   enables protected mode, and enables the service.
7. `provisioning-scripts/60-configure-threadit.sh` configures the application's
   MariaDB credentials and PHP-FPM environment, creates the application
   database/user, imports the schema once, and restarts PHP-FPM.
8. `provisioning-scripts/70-security.sh` enables `ufw` (SSH, 80, 443), creates a
   self-signed certificate and switches the front Nginx to HTTPS with an HTTP
   redirect, and sets a generated Redis password that is passed to PHP-FPM as
   `THREADIT_REDIS_PASSWORD`. The certificate is in `/etc/ssl/threadit/`, the
   password in `/etc/threadit/redis-password`.

The individual scripts can be run again with `vagrant provision`; the database
schema marker prevents the initial schema import from being repeated. The
optional demo data is not loaded by provisioning.

## Local credentials and data

The ThreadIt database password is generated inside the guest on first
provisioning and saved at `/etc/threadit/db-password`. PHP-FPM receives the
database connection settings through its pool configuration. The application
database user is `threadit_app` and is limited to CRUD permissions on the
`threadit` database. Neither the database password nor PHP-FPM's secret-bearing
configuration belongs in source control.

The application schema is imported from `ThreadIt/sql/Threadit.sql` into the
VM's MariaDB database. To load the optional demo records manually, run from
`vagrant-setup`:

```sh
vagrant ssh -c "sudo mysql threadit < /var/www/threadit/sql/demoData.sql"
```

Redis is a loopback-only service protected by a generated password. The app
uses it for cache data, not as a database or session store. The HTTPS
certificate is self-signed, so browsers warn. For a multi-VM or production
deployment, service networking, secret management, backups, a certificate
from a real CA and access controls would need to be designed separately.
