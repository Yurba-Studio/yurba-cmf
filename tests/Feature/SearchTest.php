<?php

namespace Yurba\Cmf\Tests\Feature;

use Illuminate\Support\Facades\Gate;
use Yurba\Cmf\Tests\Fixtures\Post;
use Yurba\Cmf\Tests\Fixtures\PostPolicy;
use Yurba\Cmf\Tests\TestCase;

class SearchTest extends TestCase
{
    public function test_hidden_records_do_not_crowd_out_visible_ones(): void
    {
        Gate::policy(Post::class, PostPolicy::class);
        for ($i = 1; $i <= 25; $i++) {
            Post::create(['title' => "Hidden match {$i}", 'slug' => "h{$i}"]);
        }
        Post::create(['title' => 'Visible match', 'slug' => 'v']);

        $this->actingAs($this->admin())
            ->get('/admin/search?q=match')
            ->assertOk()
            ->assertSee('Visible match')
            ->assertDontSee('Hidden match');
    }
}
