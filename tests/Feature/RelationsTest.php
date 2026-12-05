<?php

namespace Yurba\Cmf\Tests\Feature;

use Yurba\Cmf\Revisions\Revision;
use Yurba\Cmf\Seo\Seo;
use Yurba\Cmf\Tests\Fixtures\Article;
use Yurba\Cmf\Tests\Fixtures\Post;
use Yurba\Cmf\Tests\Fixtures\Tag;
use Yurba\Cmf\Tests\TestCase;

class RelationsTest extends TestCase
{
    public function test_seo_is_saved_with_the_record_and_purged_on_delete(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/posts', [
            'title' => 'Hello',
            'slug' => 'hello',
            'seo' => ['meta_title' => 'Meta', 'noindex' => '1'],
        ])->assertSessionHasNoErrors();

        $post = Post::firstOrFail();
        $seo = Seo::for($post);
        $this->assertSame('Meta', $seo->meta_title);
        $this->assertTrue($seo->noindex);

        $this->actingAs($admin)->delete("/admin/posts/{$post->id}");

        $this->assertSame(0, Seo::count());
        $this->assertSame(0, Revision::count());
    }

    public function test_seo_resolve_falls_back(): void
    {
        $post = Post::create(['title' => 'Hello', 'slug' => 'hello']);

        $this->assertSame(
            ['title' => 'Fallback', 'description' => null, 'image' => null, 'noindex' => false],
            Seo::resolve($post, ['title' => 'Fallback'])
        );
    }

    public function test_belongs_to_many_syncs_only_known_ids(): void
    {
        $a = Tag::create(['name' => 'a']);
        $b = Tag::create(['name' => 'b']);

        $this->actingAs($this->admin())->post('/admin/posts', [
            'title' => 'Hello',
            'slug' => 'hello',
            'tags' => [$a->id, '999', ['nested']],
        ])->assertSessionHasNoErrors();

        $this->assertSame([$a->id], Post::firstOrFail()->tags->pluck('id')->all());
        $this->assertNotNull($b);
    }

    public function test_editor_body_is_sanitized_on_save(): void
    {
        $this->actingAs($this->admin())->post('/admin/posts', [
            'title' => 'Hello',
            'slug' => 'hello',
            'body' => '<p>Text</p><script>alert(1)</script>',
        ]);

        $this->assertSame('<p>Text</p>', Post::firstOrFail()->body);
    }

    public function test_array_posted_to_a_plain_field_is_not_a_500(): void
    {
        $article = Article::create(['title' => 'Hello', 'author' => 'Ann']);
        $this->actingAs($this->admin());

        $this->put("/admin/articles/{$article->id}", ['title' => 'Hello', 'author' => ['x']])
            ->assertRedirect();

        $this->assertNull($article->fresh()->author);

        $this->post('/admin/posts', ['title' => 'Hi', 'slug' => 'hi', 'body' => ['x']])
            ->assertRedirect();

        $this->assertSame('', Post::where('slug', 'hi')->value('body'));
    }
}
