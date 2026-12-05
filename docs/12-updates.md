# Updates

## By hand

```bash
composer update yurba/cmf
php artisan vendor:publish --tag=yurba-assets --force
php artisan migrate
```

Refresh the assets with the `yurba-assets` tag, not `yurba:install --force`: that would overwrite your
`config/yurba.php` too.

## From the panel

Settings, then Updates, shows the installed version and the newest release on Packagist with the same major version,
with a link to what changed. "Update" queues it; within a minute the scheduler:

1. puts the site in maintenance mode;
2. runs `composer update yurba/cmf --with-dependencies --no-dev`;
3. publishes the assets, runs the migrations, clears and rebuilds the caches;
4. takes the site out of maintenance mode.

If composer fails, `composer.json` and `composer.lock` are put back and `composer install` restores `vendor`. The site
comes out of maintenance mode in any case. The page shows the log while it runs.

It needs the scheduler in cron, run by the user that owns the project files (see
[Installation](02-installation.md)). Without it the button is disabled; update on the server instead:

```bash
php artisan yurba:update --check   # the installed and the newest version
php artisan yurba:update --now     # update now, as the panel would
```

- Only users allowed by `Yurba::authorizeUpdatesUsing()` see the page (everyone in the panel by default).
- A development version or a local path install can only be updated with composer.
- `YURBA_UPDATES=false` turns the page and its scheduler task off.
- The scheduler starts a process only when an update is queued; otherwise it just records that it's alive.

Back up the database before updating: migrations run without a way back.

## Deploy scripts

`scripts/` has two shell scripts for a server. Copy them next to `artisan`; they work from their own folder, so they
can't run from `vendor`:

```bash
cp vendor/yurba/cmf/scripts/*.sh .
```

| Script | |
| --- | --- |
| `deploy.sh` | applies the code as it is: `composer install --no-dev` from `composer.lock`, package discovery, the assets, `migrate --force`, `optimize`, `storage:link`. Run it after every deploy |
| `update-cmf.sh` | updates `yurba/cmf` to the newest release `composer.json` allows, then runs `deploy.sh`. It also removes an old local copy in `packages/yurba-cmf` |

```bash
sh update-cmf.sh   # a new YurbaCMF release
sh deploy.sh       # anything else
```

Both use `php composer.phar` when it's in the project, `composer` otherwise, and stop at the first failing step.

## Versions

Releases follow semantic versioning: a patch release fixes, a minor one adds without breaking, a major one may need
changes in your code. The panel only offers updates within the installed major version.

Next: [Commands](13-commands.md).
