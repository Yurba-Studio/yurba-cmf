<?php

namespace Yurba\Cmf\Fields;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yurba\Cmf\Support\JsonRecord;

abstract class Field
{
    public string $name;
    public string $label;
    public array $rules = [];
    public bool $sortable = false;
    public bool $searchable = false;
    public bool $onIndex = true;
    public bool $onForm = true;
    public bool $onDetail = true;
    public bool $exportable = true;
    public ?string $placeholder = null;
    public mixed $default = null;
    public ?string $help = null;

    public array $helpLinks = [];

    // preset name or pixel width; null = original
    public int|string|null $thumb = null;

    // translatable: a value per locale; copyOnCreate: seeded from the default locale; otherwise one shared value
    public bool $translatable = false;
    public bool $copyOnCreate = false;

    public ?string $tab = null;
    public ?string $section = null;

    public bool $readonly = false;

    // display-only, never validated or persisted
    public bool $virtual = false;

    // show-when: ['field' => name, 'values' => string[]]
    public ?array $condition = null;

    public function __construct(string $name, ?string $label = null)
    {
        $this->name = $name;
        $this->label = $label ?? Str::headline($name);
    }

    public static function make(string $name, ?string $label = null): static
    {
        return new static($name, $label);
    }

    public function rules(array|string $rules): static
    {
        $this->rules = is_array($rules) ? $rules : explode('|', $rules);

        return $this;
    }

    // {id} -> record key (NULL on create), e.g. unique:posts,slug,{id}
    public function rulesFor(?Model $record = null): array
    {
        $id = $record !== null && $record->exists && $record->getKey() !== null ? (string) $record->getKey() : 'NULL';

        return array_map(
            fn ($rule) => is_string($rule) ? str_replace('{id}', $id, $rule) : $rule,
            $this->rules
        );
    }

    public function sortable(bool $v = true): static
    {
        $this->sortable = $v;

        return $this;
    }

    public function searchable(bool $v = true): static
    {
        $this->searchable = $v;

        return $this;
    }

    public function onlyOnForm(): static
    {
        $this->onIndex = false;
        $this->onForm = true;

        return $this;
    }

    public function onlyOnIndex(): static
    {
        $this->onForm = false;
        $this->onIndex = true;

        return $this;
    }

    public function hideFromIndex(): static
    {
        $this->onIndex = false;

        return $this;
    }

    public function hideFromDetail(): static
    {
        $this->onDetail = false;

        return $this;
    }

    public function hideFromExport(): static
    {
        $this->exportable = false;

        return $this;
    }

    // password inputs and $hidden attributes never reach the detail page or a csv export, whatever the flags say
    public function isSensitive(?Model $model = null): bool
    {
        if ($this instanceof Text && $this->type == 'password') {
            return true;
        }

        return $model !== null && in_array($this->column(), $model->getHidden(), true);
    }

    public function placeholder(string $p): static
    {
        $this->placeholder = $p;

        return $this;
    }

    public function default(mixed $v): static
    {
        $this->default = $v;

        return $this;
    }

    public function help(string $h): static
    {
        $this->help = $h;

        return $this;
    }

    public function helpLink(string $url, string $label): static
    {
        $this->helpLinks[] = ['url' => $url, 'label' => $label];

        return $this;
    }

    public function thumb(int|string $size): static
    {
        $this->thumb = $size;

        return $this;
    }

    public function translatable(bool $v = true): static
    {
        $this->translatable = $v;

        return $this;
    }

    public function copyOnCreate(bool $v = true): static
    {
        $this->translatable = true;
        $this->copyOnCreate = $v;

        return $this;
    }

    public function tab(string $tab): static
    {
        $this->tab = $tab;

        return $this;
    }

    public function section(string $section): static
    {
        $this->section = $section;

        return $this;
    }

    public function readonly(bool $v = true): static
    {
        $this->readonly = $v;

        return $this;
    }

    // booleans normalise to '1'/'0' to match the submitted checkbox value
    public function visibleWhen(string $field, mixed $values): static
    {
        $values = is_array($values) ? $values : [$values];

        $this->condition = [
            'field' => $field,
            'values' => array_map(
                fn ($v) => $v === true ? '1' : ($v === false ? '0' : (string) $v),
                $values
            ),
        ];

        return $this;
    }

    public function passesCondition(array $input): bool
    {
        if ($this->condition === null) {
            return true;
        }

        $actual = $input[$this->condition['field']] ?? null;
        // an array posted in its place would be "Array to string", which Laravel turns into a 500
        $actual = is_scalar($actual) ? (string) $actual : '';

        return in_array($actual, $this->condition['values'], true);
    }

    public function column(): string
    {
        return $this->name;
    }

    public function value(Model $model): mixed
    {
        return $model->{$this->column()};
    }

    public function indexValue(Model $model): string
    {
        return (string) ($this->value($model) ?? '');
    }

    public function formValue(Model $model): mixed
    {
        return old($this->name, $model->exists ? $this->value($model) : $this->default);
    }

    public function fill(Request $request, Model $model): void
    {
        $value = $request->input($this->name);

        if (is_array($value) && ! $this->acceptsArray($model)) {
            $value = null;
        }

        $model->{$this->column()} = $value;
    }

    // name[]=... on a plain column would be a 500 on save
    protected function acceptsArray(Model $model): bool
    {
        $column = $this->column();

        return $model instanceof JsonRecord
            || $model->hasCast($column)
            || $model->hasSetMutator($column)
            || $model->hasAttributeSetMutator($column);
    }

    // multi-key fields (the SEO block) override this to load all their keys
    public function hydrate(Model $record, array $stored): void
    {
        $col = $this->column();
        $record->{$col} = $stored[$col] ?? $this->default;
    }

    public function afterSave(Request $request, Model $model): void
    {
    }

    abstract public function component(): string;

    // text | boolean | badge | image
    public function indexComponent(): string
    {
        return 'text';
    }

    public function isHtml(): bool
    {
        return false;
    }
}
