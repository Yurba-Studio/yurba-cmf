# Installation

Before installation, make sure you have the following:

| Name | Version |
| --- | --- |
| PHP | 8.2+ |
| Laravel | 11 or 12 |
| GD | any; without it images are stored as they are uploaded |

## Installing the package

```bash
composer require yurba/cmf
php artisan yurba:install   # config/yurba.php, the panel's assets, the app/Admin folder
php artisan migrate         # media, revisions, seo, redirects, content, translations, optimisation log
```

The service provider is discovered automatically. The panel's CSS and JS ship built; there is no npm step.

## Who may enter

By default the panel lets in users with a truthy `is_admin` attribute. Set your own rule in a service provider:

```php
use Yurba\Cmf\Facades\Yurba;

Yurba::authorizeUsing(fn ($user) => $user->is_admin);
```

What a user may do inside is decided by the model policies: see [Authorization](10-authorization.md).

## The first login

The panel signs in through your app's guard (`web` by default) and has no user table of its own. Mark an existing user
in `php artisan tinker`:

```php
$user = App\Models\User::first();
$user->is_admin = true;
$user->save();
```

Then sign in at `/admin` with that user's email and password. Failed logins are throttled: 5 attempts a minute by
default (`login_throttle` in the config).

## The address

The panel lives at `/admin`. Change it with `prefix` in `config/yurba.php` or `YURBA_PREFIX` in `.env`; the middleware
and the guard are set next to it.

## The scheduler

Scheduled publishing and updates from the panel need Laravel's scheduler. One cron entry runs it:

```
* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1
```

Run it as the user that owns the project files: an update writes to `vendor`.

## What gets installed

| Path | |
| --- | --- |
| `config/yurba.php` | the panel's configuration: see [Configuration](11-configuration.md) |
| `app/Admin/` | your resources, settings pages and custom pages |
| `public/vendor/yurba/` | the panel's CSS and JS; refreshed on every update |
| `yurba_*` tables | media, revisions, SEO, redirects, content pages, translations, the optimisation log |

Next: [The model](03-resources/01-model.md).
