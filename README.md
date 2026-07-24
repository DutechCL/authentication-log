# TWGroup Authentication Log

Laravel package that records successful logins, failed login attempts, and logouts.

Compatible with **PHP 7.4+** and **Laravel 7–11**.

## Requirements

- PHP `^7.4|^8.0`
- Laravel / Illuminate components `^7|^8|^9|^10|^11`

## Installation

```bash
composer require twgroup/authentication-log:^1.0
php artisan vendor:publish --tag=authentication-log-migrations
php artisan migrate
```

Optional: publish the config file.

```bash
php artisan vendor:publish --tag=authentication-log-config
```

### Private / VCS install

If the package is not on Packagist, add a VCS (or path) repository in the app `composer.json`:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "git@github.com:ORGANIZATION/authentication-log.git"
        }
    ],
    "require": {
        "twgroup/authentication-log": "^1.0"
    }
}
```

For local development with a path repository:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "packages/twgroup/authentication-log"
        }
    ],
    "require": {
        "twgroup/authentication-log": "^1.0"
    }
}
```

## What it logs

| Event | Behavior |
|-------|----------|
| Successful login | New row with `login_successful = true` |
| Failed login | New row with `login_successful = false` (morph may be null if user was not found) |
| Logout | Updates the latest open successful login (`logout_at`) |

Listening to Laravel Auth events: `Login`, `Failed`, `Logout`.

## Table columns

- `id`
- `authenticatable_type` / `authenticatable_id` (nullable morph)
- `ip_address`
- `user_agent`
- `login_at`
- `login_successful`
- `logout_at`

Default table name: `authentication_logs`.

## Configuration

File: `config/authentication-log.php` (or package defaults via merge).

| Key | Default | Description |
|-----|---------|-------------|
| `table` | `authentication_logs` | Database table name |
| `retention_days` | `90` | Days to keep before prune (`AUTHENTICATION_LOG_RETENTION_DAYS`) |
| `log_successful` | `true` | Record successful logins |
| `log_failed` | `true` | Record failed logins |
| `log_logout` | `true` | Record logouts |

## Prune command

```bash
php artisan authentication-log:prune
php artisan authentication-log:prune --days=30
php artisan authentication-log:prune --dry-run
```

Schedule example:

```php
$schedule->command('authentication-log:prune')->daily()->at('02:00');
```

## Authenticatable relation

```php
use Twgroup\AuthenticationLog\Traits\HasAuthenticationLogs;

class User extends Authenticatable
{
    use HasAuthenticationLogs;
}

// $user->authenticationLogs;
```

## Migrations: publish vs load

This package **publishes** migrations (does not auto-load them). That is the recommended practice for reusable packages: the host app owns the migration file, can review it in PRs, customize it if needed, and avoid surprise schema changes on package upgrades.

## Tests

```bash
composer install
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for release notes.

## License

The MIT License (MIT). Please see [LICENSE](LICENSE) for details.
