# ThreadIt application

ThreadIt is a discussion forum written in plain PHP with a self-made MVC
structure. Users can register, log in, create and delete threads, comment,
vote, search, and manage their profiles.

This document describes both the application's structure and how it uses the
services in the Vagrant stack. The VM, Nginx instances, PHP-FPM, MariaDB, Redis,
and provisioning sequence are described in the adjacent
[STACK-DESCRIPTION.md](../STACK-DESCRIPTION.md).

## Application structure

- `code/index.php` is the front controller and route dispatcher.
- `code/controller/` contains request handlers and application-level
  validation.
- `code/model/` contains the data access and business logic. `DBInit.php`
  manages the PDO connection; `Thread.php` and `Comment.php` access discussion
  data; `RedisCache.php` implements the Redis cache-aside helper.
- `code/view/` contains templates, and `code/resources/` contains JavaScript
  and other front-end assets.
- `sql/Threadit.sql` defines the application schema. `sql/demoData.sql`
  contains optional sample records.

## PHP-FPM and MariaDB

The web-facing Nginx instance does not execute PHP. It passes requests for the
front controller to PHP-FPM over the version-specific Unix socket, for
example `/run/php/php8.3-fpm.sock`. PHP-FPM executes `code/index.php` and the
application's included controllers, models, and views.

`code/model/DBInit.php` builds a PDO connection from the `THREADIT_DB_HOST`,
`THREADIT_DB_NAME`, `THREADIT_DB_USER`, and `THREADIT_DB_PASSWORD` environment
variables. The stack's `60-configure-threadit.sh` provisioning script sets
these values in the PHP-FPM pool configuration and creates the matching
`threadit_app` MariaDB account. The app connects to MariaDB at `127.0.0.1`
using the `threadit` database. The password is generated and stored inside
the VM, not in this repository.

## Redis caching

Redis is accessed by PHP-FPM through the PHP Redis extension. The stack
provisions the local Redis service and supplies `THREADIT_REDIS_HOST` and
`THREADIT_REDIS_PORT` to PHP-FPM; in this VM, these are `127.0.0.1` and
`6379`. `code/model/RedisCache.php` reads these values and connects to Redis.
Requests from a user's browser never connect directly to Redis.

The cache uses JSON values and a 30-second TTL. It caches shared thread data:

- The thread list (`threadit:v1:threads:list`).
- Individual thread details and vote totals
  (`threadit:v1:thread:<id>:detail`).
- A thread's comments and comment vote totals
  (`threadit:v1:thread:<id>:comments`).

After writes, the models invalidate affected keys: thread creation/deletion
invalidates the list, thread voting invalidates the list and thread details,
and comment creation/deletion/voting invalidates that thread's comments.
Profile changes or account deletion clear the ThreadIt cache namespace because
cached thread/comment records include author names.

Per-user vote state is queried separately and is not cached, so a cached
public thread or comment result does not contain one user's personalized vote.
Search results and PHP sessions are not cached in Redis. If Redis is
unavailable, the cache helper logs the connection or operation error and the
model reads from MariaDB instead.

## Paths, `PATH_INFO`, and routing

The application is served with `code/` as its document root. Requests pass
through two Nginx instances: the front proxy on port 80 forwards them to the
web Nginx instance on `127.0.0.1:8080`. The web instance serves matching
static files directly. For a path that is not a file or directory, it
internally rewrites the request to `/index.php/<original-path>`.

For example, `/thread/show?id=42` is rewritten internally to
`/index.php/thread/show?id=42`:

1. Nginx's `fastcgi_split_path_info` separates `/index.php` from the trailing
   `/thread/show` portion.
2. Nginx passes the front-controller filename as `SCRIPT_FILENAME` and the
   trailing portion as `PATH_INFO` to PHP-FPM. The query string remains
   separate, so PHP exposes `id=42` through `$_GET["id"]`.
3. In `code/index.php`, the app trims leading/trailing slashes from
   `$_SERVER["PATH_INFO"]`; its route key becomes `thread/show`.
4. The route map selects the `thread/show` handler, which checks the request
   method and query parameter, then calls
   `ThreadController::showThread($_GET["id"])`.
5. The controller gets thread and comment records through the models and
   renders the appropriate view.

`SCRIPT_NAME` identifies the front controller and is used to define `BASE_URL`
for redirects and links. The query string is not part of the route key.
Requests for PHP files other than the front controller are rejected by the
web Nginx configuration; PHP is executed through PHP-FPM rather than served as
static source.
