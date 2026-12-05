<?php

namespace Yurba\Cmf\Tests\Feature;

use Illuminate\Http\UploadedFile;
use Yurba\Cmf\Tests\Fixtures\Post;
use Yurba\Cmf\Tests\TestCase;

class ImportExportTest extends TestCase
{
    protected function import(string $csv)
    {
        return $this->actingAs($this->admin())->post('/admin/posts/import', [
            'file' => UploadedFile::fake()->createWithContent('posts.csv', $csv),
        ]);
    }

    protected function importErrors(): array
    {
        return session('errors')?->all() ?? [];
    }

    public function test_export_lists_columns_and_neutralises_formulas(): void
    {
        Post::create(['title' => '=SUM(A1)', 'slug' => 'a', 'secret' => 'token']);

        $csv = $this->actingAs($this->admin())
            ->get('/admin/posts/export')
            ->assertOk()
            ->streamedContent();

        $lines = array_map('str_getcsv', explode("\n", trim(preg_replace('/^\xEF\xBB\xBF/', '', $csv))));
        $this->assertSame(['id', 'title', 'slug', 'body'], $lines[0]);
        $this->assertSame("'=SUM(A1)", $lines[1][1]);
        $this->assertStringNotContainsString('token', $csv);
    }

    public function test_import_creates_updates_and_reports_failed_rows(): void
    {
        $existing = Post::create(['title' => 'Old', 'slug' => 'a']);

        $this->import("id,title,slug\n,New,new\n{$existing->id},Changed,a\n,Dup,a\n")
            ->assertRedirect('/admin/posts');

        $this->assertSame('Changed', $existing->fresh()->title);
        $this->assertTrue(Post::where('slug', 'new')->exists());
        $this->assertFalse(Post::where('title', 'Dup')->exists());
        $this->assertCount(1, $this->importErrors());
        $this->assertStringContainsString('1 created, 1 updated', session('yurba_status'));
    }

    public function test_import_refuses_new_rows_without_a_required_column(): void
    {
        $this->import("title\nNo slug here\n");

        $this->assertSame(0, Post::count());
        $this->assertCount(1, $this->importErrors());
    }

    public function test_exported_formula_round_trips_through_import(): void
    {
        $this->import("title,slug\n'=SUM(A1),f\n");

        $this->assertSame('=SUM(A1)', Post::where('slug', 'f')->value('title'));
    }

    public function test_import_is_off_unless_the_resource_enables_it(): void
    {
        $this->actingAs($this->admin())->get('/admin/articles/import')->assertForbidden();
    }
}
