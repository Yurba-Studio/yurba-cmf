<?php

namespace Yurba\Cmf\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Orchestra\Testbench\TestCase as BaseTestCase;
use Yurba\Cmf\ServiceProvider;
use Yurba\Cmf\Settings\Store;
use Yurba\Cmf\Tests\Fixtures\ArticleResource;
use Yurba\Cmf\Tests\Fixtures\PostResource;
use Yurba\Cmf\Tests\Fixtures\SecretSettings;
use Yurba\Cmf\Tests\Fixtures\User;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function getPackageProviders($app): array
    {
        return [ServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('yurba.resources', [PostResource::class, ArticleResource::class]);
        $app['config']->set('yurba.media.optimize', false);
        $app['config']->set('yurba.settings', [SecretSettings::class]);
        $app['config']->set('yurba.publish_scheduler', false);
        $app['config']->set('yurba.redirects.enabled', false);
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/migrations');
    }

    protected function setUp(): void
    {
        parent::setUp();

        @unlink(storage_path('app/yurba-settings.json'));
        Store::flush();
        PostResource::$explode = false;
    }

    protected function admin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => bcrypt('secret'),
            'is_admin' => true,
        ]);
    }
}
