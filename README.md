# YurbaCMF

A lightweight, dependency-free auto-CRUD admin panel and content framework for Laravel in plain Blade and vanilla CSS.

[Documentation](docs/index.md) ⋅ [Packagist](https://packagist.org/packages/yurba/cmf)

A resource class names an Eloquent model and lists its fields; the panel builds the list, the forms, validation and
saving from it. Your models stay ordinary models, and there is no front-end build step. Next to the CRUD screens come a
media library, revisions, scheduled publishing, SEO fields, a sitemap, redirects, settings and per-language content.
See [What is YurbaCMF?](docs/01-start.md).

![The YurbaCMF admin panel](docs/images/panel.png)

## Install

Requirements: PHP 8.2+ and Laravel 11 or 12; GD for image optimisation.

```bash
composer require yurba/cmf
php artisan yurba:install
php artisan migrate
```

The panel is at `/admin` and lets in users with a truthy `is_admin`. See [Installation](docs/02-installation.md) for
your own rule and the first login, and [The resource class](docs/03-resources/02-resource-class.md) to describe a model.

## Main commands

| Command | What it does |
| --- | --- |
| `yurba:install` | Publish the config and assets, create `app/Admin` |
| `yurba:resource Post --from-schema --register` | Generate a resource from a table and register it |
| `yurba:field ColorPicker` | Generate a custom field and its view |
| `yurba:settings General --register` | Generate a settings page |
| `yurba:media-optimize` | Optimise library images uploaded before |
| `yurba:update` | Update YurbaCMF (`--check` for versions only) |

All commands: [Commands](docs/13-commands.md).

## Documentation

The full documentation is in [docs/](docs/index.md):

- [What is YurbaCMF?](docs/01-start.md) and [Installation](docs/02-installation.md)
- Resources: [the model](docs/03-resources/01-model.md), [the resource class](docs/03-resources/02-resource-class.md),
  [lists](docs/03-resources/03-lists.md), [actions and CSV](docs/03-resources/04-actions.md)
- Fields: [types](docs/04-fields/01-field-types.md), [modifiers](docs/04-fields/02-modifiers.md),
  [relations and repeaters](docs/04-fields/03-relations-and-repeaters.md),
  [editor and slug](docs/04-fields/04-editor-and-slug.md), [custom fields](docs/04-fields/05-custom-fields.md)
- Publishing: [revisions](docs/05-publishing/01-revisions.md),
  [scheduled publishing](docs/05-publishing/02-scheduled-publishing.md),
  [preview and trash](docs/05-publishing/03-preview-and-trash.md)
- [SEO field](docs/06-seo/01-seo-field.md), [sitemap](docs/06-seo/02-sitemap.md), [redirects](docs/06-seo/03-redirects.md)
  and the [media library](docs/07-media-library.md)
- Pages: [settings pages](docs/08-pages/01-settings-pages.md), [custom pages](docs/08-pages/02-custom-pages.md),
  [content pages](docs/08-pages/03-content-pages.md)
- Languages: [the panel's language](docs/09-languages/01-panel-language.md),
  [translatable content](docs/09-languages/02-translatable-content.md)
- [Authorization](docs/10-authorization.md), [configuration](docs/11-configuration.md), [updates](docs/12-updates.md)

## Contributing

Run the test suite with:

```bash
composer install
composer test
```

The tests run on SQLite in memory and need nothing else.
