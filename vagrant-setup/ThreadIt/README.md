# ThreadIT

ThreadIT is a discussion forum web application built with plain PHP to demonstrate a self-written MVC architecture. Users can register, log in, create threads, write comments, vote on content, search the site, and manage their profile.

## Overview
This project is a compact example of a custom MVC structure without a framework. The application is split into clear layers so that each part has a specific responsibility:

- The entry point in [code/index.php](code/index.php) receives the request and routes it to the correct controller.
- Controllers in [code/controller](code/controller) handle user input, enforce basic validation, and decide which action to perform.
- Models in [code/model](code/model) contain the database access logic and business rules for users, threads, comments, and votes.
- Views in [code/view](code/view) and assets in [code/resources](code/resources) handle the presentation layer and frontend behavior.

This separation makes the project easier to follow and extend while still staying lightweight and educational.

## Key Features
- User registration, login, logout, and profile management
- Creating, viewing, and deleting discussion threads
- Adding comments and voting on threads/comments
- Search functionality for threads and users
- AJAX-based interactions for comments and voting

## Technologies Used
- PHP for routing, controllers, and server-side logic
- MySQL with PDO for data storage
- HTML, CSS, and JavaScript for the frontend
- Session-based authentication

## Setup
The Vagrant development environment is configured in the parent directory. From that directory, run:

```sh
vagrant up --provision
```

Open [http://192.168.56.10](http://192.168.56.10). Vagrant syncs this repository to `/var/www/threadit`; Nginx serves `code/` as the document root, leaving `sql/` outside the web root. Provisioning imports [sql/Threadit.sql](sql/Threadit.sql) once and creates a local MariaDB application user. The password is generated inside the VM and passed to PHP-FPM; it is not stored in this repository.

The database starts without sample records. To load the optional demo data, run this once from the Vagrant directory:

```sh
vagrant ssh -c "sudo mysql threadit < /var/www/threadit/sql/demoData.sql"
```

The bundled [sql/db.sql](sql/db.sql) contains unrelated phpMyAdmin/test databases and is not used by provisioning. Redis is installed and running locally, but the application does not use it yet.

## Demo Login Information
All demo users use the same password: "Test123!"

Available usernames:
- tech_guru
- code_newbie
- alice_dev
- bob_coder
- database_boss
- charlie_brown
- web_weaver
- shadow_coder
- pixel_perfect
- stack_master

## Notes
This project is intended as a practical example of a self-written MVC structure in PHP, focused on clarity, separation of concerns, and straightforward implementation.