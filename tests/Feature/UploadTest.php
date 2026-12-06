<?php

namespace Yurba\Cmf\Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Yurba\Cmf\Fields\Video;
use Yurba\Cmf\Media\Media;
use Yurba\Cmf\Tests\Fixtures\Post;
use Yurba\Cmf\Tests\TestCase;

class UploadTest extends TestCase
{
    protected array $published = [];

    protected function tearDown(): void
    {
        foreach ($this->published as $url) {
            @unlink(public_path(ltrim($url, '/')));
        }

        parent::tearDown();
    }

    // fake() reports the mime of the name; a real file is sniffed by content, as in production
    protected function realFile(string $name, string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'yup');
        file_put_contents($path, $content);

        return new UploadedFile($path, $name, null, null, true);
    }

    // a valid grey png built with zlib only, so the tests don't need gd
    protected function png(int $width = 10, int $height = 10): string
    {
        $chunk = fn (string $type, string $data) => pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));
        $rows = str_repeat("\0".str_repeat("\x80", $width), $height);

        return "\x89PNG\r\n\x1a\n"
            .$chunk('IHDR', pack('NNCCCCC', $width, $height, 8, 0, 0, 0, 0))
            .$chunk('IDAT', gzcompress($rows))
            .$chunk('IEND', '');
    }

    // the smallest file sniffed as video/mp4: an ftyp box and an empty mdat box
    protected function mp4(): string
    {
        return pack('N', 24).'ftypisom'.pack('N', 512).'isommp41'.pack('N', 8).'mdat';
    }

    protected function fillVideo(Post $post, array $input, array $files = []): void
    {
        Video::make('clip')->dir('clips')->fill(Request::create('/', 'POST', $input, [], $files), $post);
    }

    public function test_editor_upload_is_named_by_its_content(): void
    {
        $url = $this->actingAs($this->admin())
            ->postJson('/admin/_editor/upload', ['file' => $this->realFile('photo.html', $this->png())])
            ->assertOk()
            ->json('url');

        $this->published[] = $url;
        $this->assertStringStartsWith('/uploads/editor/', $url);
        $this->assertStringEndsWith('.png', $url);
        $this->assertFileExists(public_path(ltrim($url, '/')));
    }

    public function test_editor_upload_refuses_svg_and_scripts(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/admin/_editor/upload', ['file' => $this->realFile('x.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>')])
            ->assertUnprocessable();

        $this->actingAs($admin)
            ->postJson('/admin/_editor/upload', ['file' => $this->realFile('shell.php.png', '<?php echo 1;')])
            ->assertUnprocessable();
    }

    public function test_media_upload_stores_file_and_record(): void
    {
        Storage::fake('public');

        $items = $this->actingAs($this->admin())
            ->postJson('/admin/media', ['files' => [$this->realFile('cover.png', $this->png(40, 30))]])
            ->assertOk()
            ->json('items');

        $media = Media::firstOrFail();
        $this->assertCount(1, $items);
        $this->assertSame('cover.png', $media->name);
        $this->assertSame([40, 30], [$media->width, $media->height]);
        $this->assertStringEndsWith('.png', $media->path);
        Storage::disk('public')->assertExists($media->path);
    }

    public function test_media_refuses_svg_even_when_configured(): void
    {
        Storage::fake('public');
        config(['yurba.media.mimes' => 'png,svg']);

        $this->actingAs($this->admin())
            ->postJson('/admin/media', ['files' => [$this->realFile('x.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>')]])
            ->assertUnprocessable();

        $this->assertSame(0, Media::count());
    }

    public function test_media_delete_removes_the_file(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->postJson('/admin/media', ['files' => [$this->realFile('a.png', $this->png())]]);
        $media = Media::firstOrFail();

        $this->actingAs($admin)->delete("/admin/media/{$media->id}");

        $this->assertSame(0, Media::count());
        Storage::disk('public')->assertMissing($media->path);
    }

    public function test_video_field_stores_the_file_by_its_content(): void
    {
        $post = new Post;
        $this->fillVideo($post, [], ['clip' => $this->realFile('intro.mov', $this->mp4())]);

        $this->published[] = $post->clip;
        $this->assertStringStartsWith('/uploads/clips/', $post->clip);
        $this->assertStringEndsWith('.mp4', $post->clip);
        $this->assertFileExists(public_path(ltrim($post->clip, '/')));
    }

    public function test_video_field_refuses_other_files(): void
    {
        $this->expectException(ValidationException::class);

        $this->fillVideo(new Post, [], ['clip' => $this->realFile('intro.mp4', '<html><script>alert(1)</script></html>')]);
    }

    public function test_video_field_keeps_or_removes_the_stored_video(): void
    {
        $post = new Post;
        $post->clip = '/uploads/clips/old.mp4';

        $this->fillVideo($post, []);
        $this->assertSame('/uploads/clips/old.mp4', $post->clip);

        $this->fillVideo($post, ['clip__remove' => '1']);
        $this->assertNull($post->clip);
    }
}
