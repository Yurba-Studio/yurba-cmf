<?php

namespace Yurba\Cmf\Tests\Fixtures;

use Yurba\Cmf\Fields\BelongsToMany;
use Yurba\Cmf\Fields\Editor;
use Yurba\Cmf\Fields\SeoField;
use Yurba\Cmf\Fields\Text;
use Yurba\Cmf\Resources\Resource;

class PostResource extends Resource
{
    public static string $model = Post::class;

    // afterSave() throws, to check that a failed save leaves nothing behind
    public static bool $explode = false;

    public function fields(): array
    {
        $fields = [
            Text::make('title')->rules('required')->searchable(),
            Text::make('slug')->rules('required|unique:posts,slug,{id}'),
            Editor::make('body')->hideFromIndex(),
            BelongsToMany::make('tags')->relatedModel(Tag::class),
            SeoField::make(),
        ];

        if (static::$explode) {
            $fields[] = ExplodingField::make('boom');
        }

        return $fields;
    }

    public function hasRevisions(): bool
    {
        return true;
    }

    public function canImport(): bool
    {
        return true;
    }
}
