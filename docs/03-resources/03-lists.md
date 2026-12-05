# Lists

## Search and sorting

The search box above a list looks in the fields marked `->searchable()`; a column marked `->sortable()` sorts by its
header. `%` and `_` in the search are taken literally.

The search in the panel's header looks in every resource with `globallySearchable()` and shows only the records the user
may open.

## Filters

`filters()` returns the filter bar. A filter's value arrives as `?f[key]=...` and narrows both the list and the CSV
export.

| Filter | Column | |
| --- | --- | --- |
| `SelectFilter` | any | one of `->options([...])` |
| `BooleanFilter` | boolean | yes, no, any |
| `DateRangeFilter` | date | from, to |

```php
use Yurba\Cmf\Filters\BooleanFilter;
use Yurba\Cmf\Filters\DateRangeFilter;
use Yurba\Cmf\Filters\SelectFilter;

public function filters(): array
{
    return [
        SelectFilter::make('status')->options(['draft' => 'Draft', 'publish' => 'Published']),
        BooleanFilter::make('featured'),
        DateRangeFilter::make('created_at', 'Created'),
    ];
}
```

The first argument is the column, the second the label.

## Drag-and-drop order

Return an integer column from `reorderable()` and the list gets drag handles; the new order is saved to that column.

```php
public function reorderable(): ?string
{
    return 'sort';
}
```

The list is then sorted by that column by default.

Next: [Actions](04-actions.md).
