<?php

namespace Yurba\Cmf\Tests\Feature;

use Yurba\Cmf\Fields\Text;
use Yurba\Cmf\Revisions\Revision;
use Yurba\Cmf\Seo\Seo;
use Yurba\Cmf\Tests\Fixtures\Post;
use Yurba\Cmf\Tests\Fixtures\PostResource;
use Yurba\Cmf\Tests\TestCase;

class ResourceTest extends TestCase
{
    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/admin/posts')->assertRedirect('/admin/login');
    }

    public function test_non_admin_is_refused(): void
    {
        $user = $this->admin();
        $user->update(['is_admin' => false]);

        $this->actingAs($user)->get('/admin/posts')->assertForbidden();
    }

    public function test_store_creates_record_and_revision(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/posts', ['title' => 'Hello', 'slug' => 'hello'])
            ->assertRedirect('/admin/posts')
            ->assertSessionHasNoErrors();

        $post = Post::firstOrFail();
        $this->assertSame('hello', $post->slug);
        $this->assertSame(1, Revision::query()->where('revisionable_id', $post->id)->count());
    }

    public function test_unique_rule_ignores_the_record_being_edited(): void
    {
        $post = Post::create(['title' => 'A', 'slug' => 'a']);

        $this->actingAs($this->admin())
            ->put("/admin/posts/{$post->id}", ['title' => 'A2', 'slug' => 'a'])
            ->assertSessionHasNoErrors();

        $this->assertSame('A2', $post->fresh()->title);
    }

    public function test_unique_rule_still_blocks_duplicates(): void
    {
        Post::create(['title' => 'A', 'slug' => 'a']);

        $this->actingAs($this->admin())
            ->post('/admin/posts', ['title' => 'B', 'slug' => 'a'])
            ->assertSessionHasErrors('slug');

        $this->assertSame(1, Post::count());
    }

    public function test_failed_after_save_rolls_back_the_record(): void
    {
        PostResource::$explode = true;
        $this->withoutExceptionHandling();
        $this->actingAs($this->admin());

        try {
            $this->post('/admin/posts', ['title' => 'Hello', 'slug' => 'hello']);
            $this->fail('afterSave() should have thrown');
        } catch (\RuntimeException $e) {
            $this->assertSame('boom', $e->getMessage());
        }

        $this->assertSame(0, Post::count());
        $this->assertSame(0, Revision::count());
        $this->assertSame(0, Seo::count());
    }

    // $hidden only hides from json; dropping it from revisions would make a restore lose the column
    public function test_revisions_keep_hidden_attributes(): void
    {
        $post = Post::create(['title' => 'A', 'slug' => 'a', 'secret' => 'token']);

        $this->actingAs($this->admin())
            ->put("/admin/posts/{$post->id}", ['title' => 'B', 'slug' => 'a'])
            ->assertSessionHasNoErrors();

        $data = (array) Revision::query()->latest('id')->firstOrFail()->data;
        $this->assertSame('B', $data['title']);
        $this->assertSame('token', $data['secret']);
    }

    public function test_revisions_leave_out_password_fields(): void
    {
        $resource = new class extends PostResource
        {
            public function fields(): array
            {
                return [Text::make('title'), Text::make('secret')->type('password')];
            }
        };
        $post = Post::create(['title' => 'A', 'slug' => 'a', 'secret' => 'hash']);

        $resource->recordRevision($post);

        $data = (array) Revision::query()->latest('id')->firstOrFail()->data;
        $this->assertSame('A', $data['title']);
        $this->assertArrayNotHasKey('secret', $data);
        $this->assertContains('remember_token', $resource->revisionExcept());
    }

    public function test_migration_strips_secrets_from_old_revisions(): void
    {
        $revision = Revision::create([
            'revisionable_type' => 'users',
            'revisionable_id' => 1,
            'data' => ['name' => 'Ann', 'password' => 'hash', 'remember_token' => 'tok'],
        ]);

        (require __DIR__.'/../../source/database/migrations/2026_12_05_000000_strip_secrets_from_yurba_revisions.php')->up();

        $this->assertSame(['name' => 'Ann'], (array) $revision->fresh()->data);
    }
}
