<?php

namespace Yurba\Cmf\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Yurba\Cmf\Fields\Field;

class ExplodingField extends Field
{
    public bool $virtual = true;

    public function afterSave(Request $request, Model $model): void
    {
        throw new \RuntimeException('boom');
    }

    public function component(): string
    {
        return 'yurba::fields.text';
    }
}
