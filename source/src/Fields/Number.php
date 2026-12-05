<?php

namespace Yurba\Cmf\Fields;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Number extends Text
{
    public string $type = 'number';

    public function fill(Request $request, Model $model): void
    {
        $value = $request->input($this->name);
        // without a numeric rule a non-numeric post reaches here, and "abc" + 0 is a TypeError
        $model->{$this->column()} = ($value === null || $value === '' || ! is_numeric($value)) ? null : $value + 0;
    }
}
