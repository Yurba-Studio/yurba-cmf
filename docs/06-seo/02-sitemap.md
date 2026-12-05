# Sitemap

`/sitemap.xml` is public, outside the panel's gate. It lists the fixed URLs from `sitemap.static` and the records of
each `sitemap.sources` entry; records marked noindex in their [SEO field](01-seo-field.md) are left out.

```php
// config/yurba.php
'sitemap' => [
    'enabled' => true,
    'static' => [
        ['loc' => '/', 'changefreq' => 'daily', 'priority' => '1.0'],
        '/about',
    ],
    'sources' => [
        [
            'model' => App\Models\Post::class,
            'route' => 'blog.show',
            'param' => 'post',
            'key' => 'slug',
            'scope' => 'published',
            'lastmod' => 'updated_at',
            'changefreq' => 'weekly',
            'priority' => '0.7',
        ],
    ],
],
```

## A source

| Key | |
| --- | --- |
| `model` | the model class |
| `route` | a named route of the record's page |
| `param` | the route's parameter |
| `key` | the attribute that fills it |
| `scope` | optional: a query scope, or a list of them |
| `filter` | optional: `column => value` conditions |
| `lastmod` | optional: the date column |
| `changefreq`, `priority` | optional: written as they are |

A static entry is a path, or an array with `loc` and the optional `lastmod`, `changefreq` and `priority`.

## Several files

A large site can split the sitemap: with `sitemaps`, `/sitemap.xml` becomes a sitemap index and each named set is
served at `/sitemap-{name}.xml`. Each set takes the same `static` and `sources` keys.

```php
'sitemaps' => [
    'pages' => ['static' => ['/', '/about']],
    'blog' => ['sources' => [/* as above */]],
],
```

Turn the sitemap off with `YURBA_SITEMAP=false`.

Next: [Redirects](03-redirects.md).
