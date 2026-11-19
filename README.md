# sk-09-virtualization: ThreadIt with Vagrant and cloud-init

ThreadIt is a small Reddit-style forum written in plain PHP: registration, login, threads, comments, votes, search and profiles. The project is about deploying it. One command creates an Ubuntu 24.04 VM and installs and configures the whole stack from shell scripts, using only `apt` packages. There are two versions of the same stack:

| Folder | Tool | Address |
|---|---|---|
| [`vagrant-setup/`](vagrant-setup/) | Vagrant + VirtualBox | `https://192.168.56.10` |
| [`cloud-init-setup/`](cloud-init-setup/) | cloud-init (Multipass) | `https://<vm-ip>` |

## Architecture

```text
Browser -> front Nginx (80, 443 in cloud-init)
        -> web Nginx (127.0.0.1:8080, separate systemd service)
        -> PHP-FPM (Unix socket)
        -> MariaDB (127.0.0.1:3306) + Redis cache (127.0.0.1:6379)
```

More detail is in [STACK-DESCRIPTION.md](vagrant-setup/STACK-DESCRIPTION.md), [APP-DESCRIPTION.md](vagrant-setup/ThreadIt/APP-DESCRIPTION.md) and [CLOUD-INIT-DESCRIPTION.md](cloud-init-setup/CLOUD-INIT-DESCRIPTION.md).

## Extra features

- Two Nginx instances: a public reverse proxy and a private web server with its own config, systemd unit and logs.
- MariaDB, Redis and the web Nginx listen on loopback only.
- The app uses a database user that can only SELECT, INSERT, UPDATE and DELETE on its own database.
- Passwords are generated during provisioning (`openssl rand`) and stored in `/etc/threadit/` with mode `0640`. The repository contains no secrets.
- Provisioning can be repeated: secrets are reused and the schema is imported once.
- Redis caches thread lists, threads and comments for 30 seconds, and the app falls back to MariaDB if Redis is down.
- Only the front controller can run PHP. Other `.php` paths return 404 and dotfiles are denied.
- Logs: Nginx access and error logs for both instances, the PHP-FPM log, and `journalctl -u <service>`.
- Both versions run `70-security.sh`:
  - `ufw` allows only SSH, 80 and 443.
  - HTTPS with TLS 1.2 and 1.3, and port 80 redirects to 443.
  - Redis requires a generated password.

## Vagrant

Needs Vagrant 2.4+ and VirtualBox 7. The VM has 4 GB RAM and 2 CPUs, and `ThreadIt/` is mounted at `/var/www/threadit`.

```sh
cd vagrant-setup
vagrant up
```

A fresh `vagrant up` with the box already downloaded took 234 s: 153 s until the VM was booted (this run needed one manual VM reset, see Limitations) and about 80 s for the eight scripts. Runs without a hang boot in about 60 s.

![vagrant up](docs/screenshots/vagrant-deploy.png)

![Services and listening ports](docs/screenshots/vagrant-services.png)

## cloud-init

[`cloud-init.yaml`](cloud-init-setup/cloud-init.yaml) sets an IPv4-only apt config with retries and the Slovenian Ubuntu mirror, installs `git`, then runs the scripts in `provisioning-scripts/` in order (`00` to `70`). The repository is private, so the VM mounts it instead of cloning it. Multipass applies `--mount` only after cloud-init has finished, so the mount is done as a second command while `runcmd` waits for it:

```sh
multipass launch 24.04 --name threadit --memory 4G --cpus 2   --cloud-init cloud-init-setup/cloud-init.yaml &
multipass mount <full path to sk-09-virtualization> threadit:/opt/sk-09
wait    # launch returns when cloud-init is done
multipass exec threadit -- cloud-init status --long
```

Tested with Multipass 1.17 on Windows (Hyper-V). From nothing to a working HTTPS site took 111 s, and `cloud-init status` reports `done`.

![multipass launch](docs/screenshots/cloud-init-deploy.png)

![Services and listening ports](docs/screenshots/cloud-init-services.png)

Firewall, HTTPS redirect, certificate and secret permissions (the Vagrant VM shows the same output):

![Security checks](docs/screenshots/cloud-init-security.png)

## Using the app

Both versions run the same app. Videos of registering, logging in, creating a thread, commenting, voting, searching and opening the profile: [Vagrant](docs/videos/vagrant-usage.mp4), [cloud-init](docs/videos/cloud-init-usage.mp4).

| Login | Thread with comment and vote | Thread list |
|---|---|---|
| ![](docs/screenshots/vagrant-03-login.png) | ![](docs/screenshots/vagrant-05-thread.png) | ![](docs/screenshots/vagrant-06-thread-list.png) |

## Limitations

- The HTTPS certificate is self-signed, so browsers show a warning. A valid certificate needs a public DNS name, for example Let's Encrypt.
- On this VirtualBox 7.2 host the first boot sometimes hangs before SSH comes up. `VBoxManage controlvm ThreadIt-Server reset` fixes it.
- There is no metrics stack, only logs.
- cloud-init runs once, on first boot.
