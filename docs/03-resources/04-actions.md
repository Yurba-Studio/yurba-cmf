# Actions

Besides Edit and Delete, a resource can add its own buttons to each row, actions on selected rows, and CSV export and
import.

## Row actions

```php
use Illuminate\Database\Eloquent\Model;

public function rowActions(?Model $record = null): array
{
    // 'icon': a Material Symbols name or your own HTML
    return ['duplicate' => ['label' => 'Duplicate', 'icon' => 'content_copy']];
}

public function runAction(string $action, Model $record): void
{
    if ($action == 'duplicate') {
        $record->replicate()->save();
    }
}
```

`$record` is `null` when the panel only needs the list of keys; when it's given, return the actions that record has.

## Bulk actions

A non-empty `bulkActions()` adds checkboxes and a selection bar. `delete` is built in; other keys go to `runBulk()`:

```php
use Illuminate\Support\Collection;

public function bulkActions(): array
{
    return ['delete' => 'Delete', 'publish' => 'Publish'];
}

public function runBulk(string $action, Collection $records): void
{
    if ($action == 'publish') {
        $records->each->update(['status' => 'publish']);
    }
}
```

`$records` holds only the records the user may update; the built-in delete takes only those they may delete.

## CSV export and import

| Member | Default | |
| --- | --- | --- |
| `canExport()` | `true` | "Export CSV": the current filters and search, in a file |
| `canImport()` | `false` | "Import CSV": rows with a known key are updated, the rest created |
| `exportColumns()` | the key and every field's column | the columns written |

An export goes back through import unchanged. Cells that start with `=`, `+`, `-` or `@` get a leading `'`, so a
spreadsheet doesn't run them as formulas; import takes it off again. Rows that fail validation are skipped and listed
after the import, and a new row without a required column is refused.

Next: [Field types](../04-fields/01-field-types.md).
