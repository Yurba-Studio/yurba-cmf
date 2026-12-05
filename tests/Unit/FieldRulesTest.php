<?php

namespace Yurba\Cmf\Tests\Unit;

use Yurba\Cmf\Fields\Text;
use Yurba\Cmf\Tests\Fixtures\Post;
use Yurba\Cmf\Tests\TestCase;

class FieldRulesTest extends TestCase
{
    public function test_id_placeholder_is_null_on_create(): void
    {
        $field = Text::make('slug')->rules('required|unique:posts,slug,{id}');

        $this->assertSame(['required', 'unique:posts,slug,NULL'], $field->rulesFor(new Post));
    }

    public function test_id_placeholder_is_the_record_key_on_edit(): void
    {
        $post = Post::create(['title' => 'A', 'slug' => 'a']);
        $field = Text::make('slug')->rules('unique:posts,slug,{id}');

        $this->assertSame(["unique:posts,slug,{$post->id}"], $field->rulesFor($post));
    }
}
