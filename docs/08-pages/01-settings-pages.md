# Settings pages

A settings page is a form whose values are kept in a JSON file, `storage/app/yurba-settings.json`: no table, no
migration. It takes the same fields as a resource.

```bash
php artisan yurba:settings General --register
```

```php
namespace App\Admin\Settings;

use Yurba\Cmf\Fields\Boolean;
use Yurba\Cmf\Fields\Text;
use Yurba\Cmf\Settings\SettingsPage;

class GeneralSettings extends SettingsPage
{
    public function fields(): array
    {
        return [
            Text::make('site_title', 'Site title')->rules('required'),
            Text::make('support_email', 'Support email')->rules('nullable|email'),
            Boolean::make('maintenance', 'Maintenance mode'),
        ];
    }
}
```

Without `--register`, list it under `settings` in `config/yurba.php`. The page appears under "Settings" in the sidebar.

## Reading the values

```php
use Yurba\Cmf\Settings\Store;

$title = Store::get('site_title', 'My site');
$down = (bool) Store::get('maintenance', false);
```

An empty value counts as unset, so `get()` returns the default. Saves are atomic and locked, and long-running workers
(queues, Octane) see changes made by other processes.

## Who sees it

`canView($user)` hides the page from the sidebar and refuses it to those who fail:

```php
public function canView($user = null): bool
{
    return $user?->email == 'owner@example.com';
}
```

## The built-in page

"Panel" in Settings (brand, logo, accent, the panel's language, rows per page) uses the same store. Hide it with
`builtin_settings => false`.

Next: [Custom pages](02-custom-pages.md).
