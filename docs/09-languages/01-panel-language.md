# The panel's language

English is built in; Russian and Ukrainian ship with the package. The admin picks a language in Settings, then Panel.
This is the panel's interface only: for your content in several languages see
[Translatable content](02-translatable-content.md).

```php
// config/yurba.php
'locale' => env('YURBA_LOCALE', 'en'),   // the default
'locales' => [                           // the choice
    'en' => 'English',
    'ru' => 'Русский',
    'uk' => 'Українська',
],
```

## How strings are translated

Interface strings are English keys run through Laravel's JSON translations (`__('Save changes')`). English needs no
file; `ru` and `uk` come from the package's `lang/{locale}.json`.

To change the wording, publish them into your app:

```bash
php artisan vendor:publish --tag=yurba-lang
```

To add a language, put `lang/{code}.json` in your app and add `code => label` to `locales`. A key missing from the file
shows in English.

Next: [Translatable content](02-translatable-content.md).
