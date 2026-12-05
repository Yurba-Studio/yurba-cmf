<?php

namespace Yurba\Cmf\Tests\Unit;

use Yurba\Cmf\Fields\Editor;
use Yurba\Cmf\Tests\TestCase;

class EditorSanitizeTest extends TestCase
{
    protected function clean(string $html): string
    {
        return (new Editor('body'))->sanitize($html);
    }

    public function test_scripts_and_handlers_are_removed(): void
    {
        $out = $this->clean('<p onclick="steal()">Hi<script>alert(1)</script></p><style>p{}</style>');

        $this->assertSame('<p>Hi</p>', $out);
    }

    public function test_javascript_links_lose_their_href(): void
    {
        foreach (['javascript:alert(1)', ' JaVaScRiPt:alert(1)', 'javascript&colon;alert(1)', 'data:text/html,x'] as $href) {
            $out = $this->clean('<a href="'.$href.'">x</a>');

            $this->assertStringNotContainsString('href', $out, $href);
            $this->assertStringContainsString('x', $out);
        }
    }

    public function test_external_links_open_in_a_new_tab_without_opener(): void
    {
        $out = $this->clean('<a href="https://example.com">x</a>');

        $this->assertStringContainsString('target="_blank"', $out);
        $this->assertStringContainsString('noopener', $out);
    }

    public function test_only_known_embed_hosts_survive(): void
    {
        $this->assertSame('', $this->clean('<iframe src="https://evil.example/x"></iframe>'));
        $this->assertStringContainsString(
            'youtube.com/embed/abc',
            $this->clean('<iframe src="https://www.youtube.com/embed/abc"></iframe>')
        );
    }

    public function test_unsafe_images_and_styles_are_dropped(): void
    {
        $this->assertSame('', $this->clean('<img src="javascript:alert(1)">'));
        $this->assertStringNotContainsString('url(', $this->clean('<span style="color: red; background-image: url(x)">t</span>'));
        $this->assertStringContainsString('color: red', $this->clean('<span style="color: red">t</span>'));
    }

    public function test_empty_markup_counts_as_empty(): void
    {
        $this->assertSame('', $this->clean('<p><br></p><p>  </p>'));
    }

    public function test_multibyte_text_survives(): void
    {
        $this->assertSame('<p>Привет, мир</p>', $this->clean('<p>Привет, мир</p>'));
    }
}
