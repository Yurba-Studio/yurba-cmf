# Field types

A field ties a model attribute to a form control and a table cell. Make one with `Field::make('column', 'Label')` (the
label is optional) and chain [modifiers](02-modifiers.md). All fields are in `Yurba\Cmf\Fields`.

| Field | |
| --- | --- |
| `Text` | one line; `->type('email')`, `'url'`, `'password'` and other input types |
| `Textarea` | several lines, `->rows(6)`; off the list by default |
| `Number` | a number, cast on save |
| `Email` | an email input |
| `Boolean` | a switch; a pill in the list |
| `Date` | a date; `->withTime()` for date and time |
| `Select` | a dropdown from `->options([...])`; `->nullable()` allows none |
| `Slug` | an editable permalink: see [Editor and slug](04-editor-and-slug.md) |
| `Image` | an upload to `public/uploads/{dir}`, `->dir('covers')`; stores the web path |
| `Video` | an MP4 or WebM upload to `public/uploads/{dir}` (`videos` by default) with a player and a remove box |
| `Media` | a file from the [media library](../07-media-library.md), or a new upload into it |
| `Editor` | rich text: see [Editor and slug](04-editor-and-slug.md) |
| `Tags` | a comma-separated list in an array column |
| `BelongsTo` | a select of related records: see [Relations and repeaters](03-relations-and-repeaters.md) |
| `BelongsToMany` | a multi-select that syncs the pivot |
| `Repeater` | rows of values in an array column |
| `Computed` | a read-only value from a callback |
| `SeoField` | meta title, description, OG image, noindex: see [SEO field](../06-seo/01-seo-field.md) |

## Together

```php
use Yurba\Cmf\Fields\{Boolean, Computed, Date, Editor, Image, Number, Select, SeoField, Text};

public function fields(): array
{
    return [
        Text::make('title')->searchable()->sortable()->rules('required|max:255'),
        Number::make('price')->rules('numeric|min:0'),
        Boolean::make('is_featured')->default(false),
        Select::make('status')
            ->options(['draft' => 'Draft', 'publish' => 'Published'])
            ->default('draft'),
        Date::make('published_at')->withTime()->onlyOnForm(),
        Image::make('cover')->dir('covers')->onlyOnForm(),
        Editor::make('body')->onlyOnForm(),
        Computed::make('reading_time', 'Read time')
            ->using(fn ($post) => ceil(str_word_count(strip_tags((string) $post->body)) / 200).' min'),
        SeoField::make()->tab('SEO'),
    ];
}
```

## Passwords

A `Text` of the `password` type never shows the stored hash: the box is empty, and left empty it keeps the password.
It never reaches the detail page, a CSV export or a revision.

```php
Text::make('password')->type('password')->rules('nullable|min:8'),
```

Hash it in the model, with a `'hashed'` cast or a mutator.

Next: [Modifiers](02-modifiers.md).
