# Relations and repeaters

Most fields need only a column name. Relations and repeaters need a little more.

## BelongsTo

A select of related records. The field name is the foreign key; say which model and which column is the title.

```php
use Yurba\Cmf\Fields\BelongsTo;

BelongsTo::make('category_id', 'Category')
    ->relatedModel(Category::class)
    ->title('name')
    ->nullable(),
```

It throws without `->relatedModel()`.

## BelongsToMany

A multi-select synced to the pivot after the record is saved. The field name is the relation method; another one can
be given with `->relation('...')`.

```php
use Yurba\Cmf\Fields\BelongsToMany;

BelongsToMany::make('tags')
    ->relatedModel(Tag::class)
    ->title('name'),
```

Only ids that exist in the related table are synced.

## Repeater

Rows of values in a json column with an `'array'` cast.

```php
use Yurba\Cmf\Fields\Repeater;

Repeater::make('specs')
    ->columns(['label' => 'Label', 'value' => 'Value'])
    ->addLabel('Add spec'),

Repeater::make('slides')
    ->columns([
        'image' => ['label' => 'Image', 'image' => true, 'dir' => 'slides'],
        'text' => ['label' => 'Text', 'editor' => true],
        'note' => ['label' => 'Note', 'textarea' => true],
    ])
    ->stacked(),
```

- A column is a text input, or an array with `'textarea' => true`, `'image' => true` (an upload per row, into `'dir'`,
  `content` by default) or `'editor' => true`.
- Rows show as a table; `->stacked()` shows them as cards, better for images and rich text.
- Each row has a "Visible" switch, saved as `visible` in the row, for the site to skip hidden rows;
  `->withVisible(false)` removes it.
- Rows can be reordered by dragging the handle at the start of a row (or the bottom of a card); with the handle
  focused, arrow up and arrow down move the row. The rows are saved in the order shown. `->reorderable(false)` removes
  the handle.

## Tags

A comma-separated input saved as an array, in a json column with an `'array'` cast.

```php
use Yurba\Cmf\Fields\Tags;

Tags::make('keywords'),
```

Next: [Editor and slug](04-editor-and-slug.md).
