<?php

namespace Yurba\Cmf\Tests\Unit;

use Illuminate\Http\Request;
use Yurba\Cmf\Http\Middleware\HandleRedirects;
use Yurba\Cmf\Redirects\Redirect;
use Yurba\Cmf\Tests\TestCase;

class RedirectTest extends TestCase
{
    protected function through(string $path, string $method = 'GET')
    {
        return (new HandleRedirects)->handle(Request::create($path, $method), fn () => response('passed'));
    }

    public function test_normalize_strips_slashes_query_and_encoding(): void
    {
        $this->assertSame('old page', Redirect::normalize('/old%20page/?x=1'));
    }

    public function test_loops_are_detected(): void
    {
        $this->assertTrue(Redirect::loops('a', ['a' => ['to' => '/b'], 'b' => ['to' => '/a']], 'site.test'));
        $this->assertTrue(Redirect::loops('a', ['a' => ['to' => 'https://site.test/a']], 'site.test'));
        $this->assertFalse(Redirect::loops('a', ['a' => ['to' => '/b']], 'site.test'));
        $this->assertFalse(Redirect::loops('a', ['a' => ['to' => 'https://other.test/a']], 'site.test'));
    }

    public function test_middleware_redirects_and_counts_hits(): void
    {
        $redirect = Redirect::create(['from' => '/old', 'to' => '/new', 'status' => 302]);

        $response = $this->through('/old');

        $this->assertSame(302, $response->getStatusCode());
        $this->assertSame(url('/new'), $response->headers->get('Location'));
        $this->assertSame(1, $redirect->fresh()->hits);
    }

    public function test_middleware_ignores_posts_admin_paths_loops_and_disabled_rows(): void
    {
        Redirect::create(['from' => '/old', 'to' => '/new']);
        Redirect::create(['from' => '/admin/x', 'to' => '/y']);
        Redirect::create(['from' => '/loop-a', 'to' => '/loop-b']);
        Redirect::create(['from' => '/loop-b', 'to' => '/loop-a']);
        Redirect::create(['from' => '/off', 'to' => '/on', 'enabled' => false]);

        $this->assertSame('passed', $this->through('/old', 'POST')->getContent());
        $this->assertSame('passed', $this->through('/admin/x')->getContent());
        $this->assertSame('passed', $this->through('/loop-a')->getContent());
        $this->assertSame('passed', $this->through('/off')->getContent());
    }
}
