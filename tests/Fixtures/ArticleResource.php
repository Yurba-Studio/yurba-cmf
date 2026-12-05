<?php

namespace Yurba\Cmf\Tests\Fixtures;

use Yurba\Cmf\Fields\Text;
use Yurba\Cmf\Resources\Resource;

class ArticleResource extends Resource
{
    public static string $model = Article::class;

    public function fields(): array
    {
        return [
            Text::make('title')->rules('required')->translatable(),
            Text::make('author'),
        ];
    }
}
