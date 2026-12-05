<?php

namespace Yurba\Cmf\Tests\Feature;

use Yurba\Cmf\Tests\Fixtures\Article;
use Yurba\Cmf\Tests\TestCase;
use Yurba\Cmf\Translations\Translation;

class TranslationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'yurba.multilang.enabled' => true,
            'yurba.multilang.default' => 'en',
            'yurba.multilang.locales' => ['en' => 'English', 'ru' => 'Russian'],
        ]);
    }

    public function test_second_locale_is_stored_apart_from_the_base_row(): void
    {
        $article = Article::create(['title' => 'Hello', 'author' => 'Ann']);

        $this->actingAs($this->admin())
            ->put("/admin/articles/{$article->id}", ['_locale' => 'ru', 'title' => 'Привет', 'author' => 'Bob'])
            ->assertSessionHasNoErrors();

        $article = $article->fresh();
        $this->assertSame('Hello', $article->title);
        $this->assertSame('Bob', $article->author);
        $this->assertSame('Привет', $article->tr('title', 'ru'));
        $this->assertSame('Hello', $article->tr('title', 'en'));
    }

    public function test_blank_translation_is_allowed_and_falls_back(): void
    {
        $article = Article::create(['title' => 'Hello']);

        $this->actingAs($this->admin())
            ->put("/admin/articles/{$article->id}", ['_locale' => 'ru', 'title' => ''])
            ->assertSessionHasNoErrors();

        $this->assertSame('Hello', $article->fresh()->tr('title', 'ru'));
    }

    public function test_default_locale_keeps_required_rules(): void
    {
        $article = Article::create(['title' => 'Hello']);

        $this->actingAs($this->admin())
            ->put("/admin/articles/{$article->id}", ['title' => ''])
            ->assertSessionHasErrors('title');
    }

    public function test_unknown_locale_writes_the_default_one(): void
    {
        $article = Article::create(['title' => 'Hello']);

        $this->actingAs($this->admin())
            ->put("/admin/articles/{$article->id}", ['_locale' => 'xx', 'title' => 'Changed'])
            ->assertSessionHasNoErrors();

        $this->assertSame('Changed', $article->fresh()->title);
        $this->assertSame(0, Translation::count());
    }

    public function test_deleting_the_record_removes_its_translations(): void
    {
        $article = Article::create(['title' => 'Hello']);
        $article->putTranslation('ru', 'title', 'Привет');

        $this->actingAs($this->admin())->delete("/admin/articles/{$article->id}");

        $this->assertSame(0, Article::count());
        $this->assertSame(0, Translation::count());
    }
}
