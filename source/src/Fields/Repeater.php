<?php

namespace Yurba\Cmf\Fields;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Yurba\Cmf\Support\Upload;

class Repeater extends Field
{
    // key => header label, or key => ['label' => ..., plus one of image/media/editor/textarea/boolean/options]
    public array $columns = ['label' => 'Label', 'value' => 'Value'];

    public bool $withVisible = true;

    public string $addLabel = 'Add row';

    // rows can be dragged (or moved with the arrow keys) by their handle; the posted order is the saved order
    public bool $reorderable = true;

    // 'table' (one row per line) or 'stacked' (one card per item)
    public string $layout = 'table';

    public function __construct(string $name, ?string $label = null)
    {
        parent::__construct($name, $label);
        $this->onIndex = false;
    }

    public function columns(array $columns): static
    {
        $this->columns = $columns;

        return $this;
    }

    public function withVisible(bool $v = true): static
    {
        $this->withVisible = $v;

        return $this;
    }

    public function addLabel(string $label): static
    {
        $this->addLabel = $label;

        return $this;
    }

    public function reorderable(bool $v = true): static
    {
        $this->reorderable = $v;

        return $this;
    }

    public function layout(string $layout): static
    {
        $this->layout = $layout;

        return $this;
    }

    public function stacked(bool $v = true): static
    {
        $this->layout = $v ? 'stacked' : 'table';

        return $this;
    }

    public function formValue(Model $model): mixed
    {
        $value = old($this->name, $model->exists ? $this->value($model) : $this->default);

        return is_array($value) ? $value : [];
    }

    public function fill(Request $request, Model $model): void
    {
        // rows arrive via POST and FILES (image uploads); union the indexes so an image-only new row isn't missed
        $posted = (array) $request->input($this->name, []);
        $indexes = array_unique(array_merge(
            array_keys($posted),
            array_keys((array) $request->file($this->name, []))
        ));

        $clean = [];
        foreach ($indexes as $i) {
            $row = (array) ($posted[$i] ?? []);
            $entry = [];
            $empty = true;

            foreach ($this->columns as $col => $conf) {
                if (is_array($conf) && ! empty($conf['image'])) {
                    $file = $request->file("{$this->name}.{$i}.{$col}");
                    $entry[$col] = $file
                        ? $this->storeImage($file, $conf['dir'] ?? 'content', "{$this->name}.{$i}.{$col}")
                        : $this->cell($row, $col); // hidden input keeps the current image
                } elseif (is_array($conf) && ! empty($conf['editor'])) {
                    $entry[$col] = (new Editor($col))->sanitize($this->cell($row, $col));
                } else {
                    $entry[$col] = $this->cell($row, $col);
                }

                // an unticked checkbox posts its hidden "0", which is not content
                if ($entry[$col] != '' && ! (is_array($conf) && ! empty($conf['boolean']) && $entry[$col] == '0')) {
                    $empty = false;
                }
            }

            if ($this->withVisible) {
                $entry['visible'] = ! empty($row['visible']);
            }

            if (! $empty) {
                $clean[] = $entry;
            }
        }

        $model->{$this->column()} = array_values($clean);
    }

    // a cell posted as an array (name[0][col][]=...) would be "Array to string", which Laravel turns into a 500
    protected function cell(array $row, string|int $col): string
    {
        $value = $row[$col] ?? '';

        return is_scalar($value) ? trim((string) $value) : '';
    }

    protected function storeImage($file, string $dir, ?string $attribute = null): string
    {
        return Upload::publicImage($file, 'uploads/'.trim($dir, '/'), $attribute ?? $this->name);
    }

    public function indexValue(Model $model): string
    {
        return (string) count((array) $this->value($model)).' items';
    }

    public function component(): string
    {
        return 'yurba::fields.repeater';
    }
}
