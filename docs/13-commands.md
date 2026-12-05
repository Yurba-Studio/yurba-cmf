# Commands

| Command | |
| --- | --- |
| `yurba:install` | publishes the config and the assets, creates `app/Admin`; `--force` overwrites published files |
| `yurba:resource {Name}` | a resource class; `--model=` another model than `App\Models\{Name}`, `--from-schema` maps the table's columns to fields, `--register` adds it to the config |
| `yurba:field {Name}` | a custom field and its Blade partial |
| `yurba:settings {Name}` | a settings page; `--register` adds it to the config |
| `yurba:media-optimize` | optimises library images that are too large; `--originals` re-encodes the rest too (lossy) |
| `yurba:publish-scheduled` | publishes scheduled records whose time has come; the scheduler runs it every minute |
| `yurba:update` | runs an update queued from the panel; `--check` shows versions, `--now` updates right away |

## Publish tags

| Tag | |
| --- | --- |
| `yurba-config` | `config/yurba.php` |
| `yurba-assets` | the panel's CSS and JS into `public/vendor/yurba`; run with `--force` after every update |
| `yurba-lang` | `lang/ru.json` and `lang/uk.json`, to change the wording |
