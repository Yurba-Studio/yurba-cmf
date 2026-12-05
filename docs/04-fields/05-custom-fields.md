# Custom fields

```bash
php artisan yurba:field ColorPicker
```

This makes `App\Admin\Fields\ColorPicker`, a `Field` subclass, and its Blade partial
`resources/views/admin/fields/color-picker.blade.php`. Use it in `fields()` like any other field.

| Member | |
| --- | --- |
| `component()` | the Blade partial of the form control |
| `indexComponent()` | the partial of the table cell; plain text by default |
| `formValue($model)` | the value the form starts with |
| `fill($request, $model)` | puts the submitted value on the model |
| `afterSave($request, $model)` | runs after the record is saved, inside the same transaction |

```php
namespace App\Admin\Fields;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Yurba\Cmf\Fields\Field;

class ColorPicker extends Field
{
    public function fill(Request $request, Model $model): void
    {
        $value = (string) $request->input($this->name);
        $model->{$this->column()} = preg_match('/^#[0-9a-f]{6}$/i', $value) ? $value : null;
    }

    public function component(): string
    {
        return 'admin.fields.color-picker';
    }
}
```

The default `fill()` drops an array submitted for a plain column (saving `null`) unless the column has a cast or a
mutator that takes it, so a crafted `name[]=` can't break the save.

Next: [Revisions](../05-publishing/01-revisions.md).
