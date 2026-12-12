# YurbaCMF Documentation

How to install YurbaCMF, describe your models in it, and set up the panel. New to it? Start with
[Getting started](01-start.md), then [Installation](02-installation.md); the rest can be read in any order.

What YurbaCMF is and what it is for: see the [README](../README.md).

## Getting started

- [Getting started](01-start.md): a first example, the main API and where to go next
- [Installation](02-installation.md): installing the package, who may enter the panel, the first login

## Resources

- [The model](03-resources/01-model.md): the columns and casts each field expects
- [The resource class](03-resources/02-resource-class.md): registering a resource and everything it can override
- [Lists](03-resources/03-lists.md): search, sorting, filters and drag-and-drop order
- [Actions](03-resources/04-actions.md): row and bulk actions, CSV export and import

## Fields

- [Field types](04-fields/01-field-types.md): the 17 built-in fields
- [Modifiers](04-fields/02-modifiers.md): rules, visibility, tabs and sections, conditional fields
- [Relations and repeaters](04-fields/03-relations-and-repeaters.md): `BelongsTo`, `BelongsToMany`, `Repeater`, `Tags`
- [Editor and slug](04-fields/04-editor-and-slug.md): rich text and permalinks
- [Custom fields](04-fields/05-custom-fields.md): a field of your own

## Content

- [Revisions](05-publishing/01-revisions.md): version history and restoring
- [Scheduled publishing](05-publishing/02-scheduled-publishing.md): draft, scheduled and published records
- [Preview and trash](05-publishing/03-preview-and-trash.md): signed draft previews and soft deletes
- [SEO field](06-seo/01-seo-field.md), [sitemap](06-seo/02-sitemap.md) and [redirects](06-seo/03-redirects.md)
- [Media library](07-media-library.md): uploads, optimisation and thumbnails

## Pages

- [Settings pages](08-pages/01-settings-pages.md): forms stored in a JSON file
- [Custom pages](08-pages/02-custom-pages.md): your own screens inside the panel
- [Content pages](08-pages/03-content-pages.md): the site's copy, one structure per page

## Languages

- [The panel's language](09-languages/01-panel-language.md): English, Russian, Ukrainian and your own
- [Translatable content](09-languages/02-translatable-content.md): a value per language for chosen fields

## Running the panel

- [Authorization](10-authorization.md): the entry gate and the policy abilities each screen asks
- [Configuration](11-configuration.md): `config/yurba.php` key by key, colours, icons, the bundled front-end
- [Updates](12-updates.md): by hand, from the panel, with the deploy scripts
- [Commands](13-commands.md): the artisan commands and publish tags
