# YurbaCMF

A lightweight, dependency-free auto-CRUD admin panel and content framework for Laravel in plain Blade and vanilla CSS.

[Documentation](docs/index.md) ⋅ [Getting started](docs/01-start.md) ⋅ [Installation](docs/02-installation.md) ⋅
[Packagist](https://packagist.org/packages/yurba/cmf)

YurbaCMF is a Laravel package that gives a site an admin panel at `/admin`. You don't write controllers, views or
validation for it: a resource class names an Eloquent model and lists its fields, and the panel builds the screens.
Next to the CRUD screens it brings the things most content sites need: a media library, revisions, scheduled publishing,
SEO fields, a sitemap, redirects, settings and per-language content.

![The YurbaCMF admin panel](docs/images/panel.png)

## Why YurbaCMF?

It is for sites where the content lives in your own Eloquent models and the panel should stay out of the way: no front-end
toolchain to keep alive, no separate app to deploy, no models to rewrite.

| | Written by hand | YurbaCMF |
| --- | --- | --- |
| List, form, detail page | a controller and views per model | a resource class with fields |
| Validation | form requests | `->rules()` on each field |
| Front-end | your own build | none: Blade and vanilla CSS, assets ship built |
| Permissions | gates in every controller | your model policies, asked on every action |
| Media, revisions, SEO, sitemap | each one to build | built in, turned on per resource |
| Updates | composer by hand | composer, or a button in the panel |

YurbaCMF doesn't own your data: models stay ordinary Eloquent models, and the panel's own tables (media, revisions,
SEO, redirects, translations) sit next to yours.

## Install

Requirements: PHP 8.2+ and Laravel 11 or 12; GD for image optimisation.

```bash
composer require yurba/cmf
php artisan yurba:install
php artisan migrate
```

The panel is at `/admin` and lets in users with a truthy `is_admin`. See [Installation](docs/02-installation.md) for
your own rule and the first login, and [The resource class](docs/03-resources/02-resource-class.md) to describe a model.

## Contributing

Run the test suite with:

```bash
composer install
composer test
```

The tests run on SQLite in memory and need nothing else.
