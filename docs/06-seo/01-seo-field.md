# SEO field

`SeoField` edits a meta title, a description, an OG image and a noindex flag for a record. The values live in the
shared `yurba_seo` table, tied to the record, so there are no columns to add to your table. They're deleted with the
record.

```php
use Yurba\Cmf\Fields\SeoField;

public function fields(): array
{
    return [
        // ...
        SeoField::make()->tab('SEO'),
    ];
}
```

## On the site

`Seo::resolve($model, $fallback)` returns the stored values, or your fallback where a value is empty, plus `noindex`:

```php
use Yurba\Cmf\Seo\Seo;

$meta = Seo::resolve($post, [
    'title' => $post->title,
    'description' => $post->excerpt,
]);
// ['title' => ..., 'description' => ..., 'image' => ..., 'noindex' => false]
```

```blade
<title>{{ $meta['title'] }}</title>
<meta name="description" content="{{ $meta['description'] }}">
@if($meta['noindex'])
    <meta name="robots" content="noindex">
@endif
```

Records marked noindex are also left out of the [sitemap](02-sitemap.md).

Next: [Sitemap](02-sitemap.md).
