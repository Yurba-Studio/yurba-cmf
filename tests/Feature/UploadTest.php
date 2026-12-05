<?php

namespace Yurba\Cmf\Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Yurba\Cmf\Media\Media;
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
}
