# Translatable content

Chosen fields of a model can have a value per language. The default language stays in the model's own row; the others
go to `yurba_translations`. Fields not marked are shared by every language.

## Languages of the site

```php
// config/yurba.php
'multilang' => [
    'enabled' => true,
    'default' => 'en',
    'locales' => [
        'en' => ['label' => 'English', 'slug' => 'en'],
        'uk' => ['label' => 'Українська', 'slug' => 'uk'],
    ],
],
```

Each language has a label and a URL slug. The same can be edited in the panel: Settings, then Panel, then Languages.

## Translatable fields

Add the `HasTranslations` trait to the model and mark fields `->translatable()`. The form gets a language bar.

```php
use Yurba\Cmf\Translations\HasTranslations;

class Post extends Model
{
    use HasTranslations;
}
```

```php
// the resource
Text::make('title')->translatable(),
Editor::make('body')->translatable(),
Image::make('cover')->copyOnCreate(),
```

`->copyOnCreate()` is translatable too, but a new language starts with the default language's value instead of an
empty one.

- Required rules apply to the default language; a translation may be left blank.
- A language that isn't configured writes the default one.
- Deleting a record deletes its translations.

## On the site

`tr()` gives the value for the current locale and falls back to the default language when there's no translation:

```blade
<h1>{{ $post->tr('title') }}</h1>
```

Next: [Authorization](../10-authorization.md).
