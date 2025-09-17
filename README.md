# EasyDine

EasyDine is a simple PHP-based restaurant discovery and table-reservation demo. It uses a static HTML/CSS template wired to PHP login/signup flows and a MySQL database.

## Prerequisites
- PHP 8.0+ with mysqli extension enabled
- MySQL 5.7+ / MariaDB 10.4+
- A web server is optional; you can use PHP's built-in server

## Project structure
- Public pages: `index.php`, `about.php`, `service.php`, `menu.php`, `reserve.php`
- Auth pages: `login.php`, `signup.php`, `logout.php`
- Core: `connection.php` (DB connection), `functions.php` (helpers, auth)
- Assets: `css/`, `js/`, `img/`, `lib/`

## Configuration
Edit `connection.php` to match your local database credentials:

```php
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "login_sample_db";
```

Create the database and a simple `users` table:

```sql
CREATE DATABASE IF NOT EXISTS login_sample_db;
USE login_sample_db;
CREATE TABLE IF NOT EXISTS users (
  user_id VARCHAR(64) PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);
```

Note: Passwords are currently stored in plain text for demo purposes only. Do NOT use this in production. Replace with `password_hash()` and `password_verify()`.

## Run locally (Windows, cmd)
From the project root:

```
php -S localhost:8000
```

Open http://localhost:8000 in your browser.

## Dynamic paths
All PHP pages now set a dynamic `<base href>` using `base_url()` from `functions.php`. This ensures relative asset links (css/js/img/lib) and internal routes work regardless of the subfolder you deploy to.

Helpers available:
- `base_url()` → absolute base URL with a trailing slash
- `url($path)` / `asset($path)` → builds absolute URLs for internal routes/assets

## Troubleshooting
- If pages redirect you to login, create a user via `signup.php` first.
- If assets 404, verify your server document root points to the project root and that `base_url()` resolves correctly when served under a subpath.
- Check PHP errors: enable display_errors in `php.ini` or set `ini_set('display_errors', 1);` for debugging.

## License
See `LICENSE.txt`.
