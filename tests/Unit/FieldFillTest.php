<?php

namespace Yurba\Cmf\Tests\Unit;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Yurba\Cmf\Fields\Field;
use Yurba\Cmf\Fields\Text;
use Yurba\Cmf\Support\JsonRecord;
use Yurba\Cmf\Tests\Fixtures\Post;
use Yurba\Cmf\Tests\TestCase;

class FieldFillTest extends TestCase
{
    protected function fill(Field $field, Model $model, mixed $value): mixed
    {
        $field->fill(Request::create('/', 'POST', [$field->name => $value]), $model);

        return $model->getAttributes()[$field->column()] ?? null;
    }

    public function test_array_on_a_plain_column_becomes_null(): void
    {
        $this->assertNull($this->fill(Text::make('title'), new Post, ['x']));
    }

    public function test_array_is_kept_on_a_settings_record(): void
    {
        $record = new class extends Model implements JsonRecord {};

        $this->assertSame(['a', 'b'], $this->fill(Text::make('links'), $record, ['a', 'b']));
    }

    public function test_array_is_kept_on_a_cast_column(): void
    {
        $model = new class extends Model
        {
            protected $casts = ['tags' => 'array'];
        };

        $this->assertSame('["a"]', $this->fill(Text::make('tags'), $model, ['a']));
    }
}
