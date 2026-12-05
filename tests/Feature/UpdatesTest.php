<?php

namespace Yurba\Cmf\Tests\Feature;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Http;
use Yurba\Cmf\Facades\Yurba;
use Yurba\Cmf\Tests\Fixtures\FakeUpdateChecker;
use Yurba\Cmf\Tests\TestCase;
use Yurba\Cmf\Updates\UpdateChecker;
use Yurba\Cmf\Updates\Updater;

class UpdatesTest extends TestCase
{
    protected Updater $updater;

    protected function setUp(): void
    {
        parent::setUp();

        FakeUpdateChecker::$version = '1.0.10';
        $this->app->bind(UpdateChecker::class, FakeUpdateChecker::class);
        $this->updater = app(Updater::class);
        @unlink($this->updater->path());

        Http::fake([
            'repo.packagist.org/*' => Http::response(['packages' => ['yurba/cmf' => [
                ['version' => '2.0.0', 'source' => ['url' => 'https://github.com/yurba-dev/yurba-cmf.git']],
                ['version' => '1.0.11'],
                ['version' => '1.0.10'],
            ]]]),
        ]);
    }

    protected function tearDown(): void
    {
        @unlink($this->updater->path());

        parent::tearDown();
    }

    protected function update(string $version = '1.0.11')
    {
        return $this->actingAs($this->admin())
            ->post('/admin/pages/updates', ['action' => 'update', 'version' => $version]);
    }

    public function test_page_shows_the_newest_version_of_the_same_major(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/pages/updates')
            ->assertOk()
            ->assertSee('1.0.11')
            ->assertSee('https://github.com/yurba-dev/yurba-cmf/compare/1.0.10...1.0.11', false)
            ->assertDontSee('2.0.0');
    }

    public function test_update_needs_a_live_scheduler(): void
    {
        $this->update()->assertRedirect('/admin/pages/updates');

        $this->assertFalse($this->updater->busy());
    }

    public function test_update_is_queued_for_the_version_shown(): void
    {
        $this->updater->heartbeat();

        $this->update();

        $state = $this->updater->state();
        $this->assertSame('queued', $state['status']);
        $this->assertSame('1.0.11', $state['target']);
        $this->assertSame('1.0.10', $state['from']);
    }

    public function test_a_version_the_admin_did_not_see_is_refused(): void
    {
        $this->updater->heartbeat();

        $this->update('1.0.12');

        $this->assertFalse($this->updater->busy());
    }

    public function test_version_posted_as_an_array_is_refused(): void
    {
        $this->updater->heartbeat();

        $this->actingAs($this->admin())
            ->post('/admin/pages/updates', ['action' => 'update', 'version' => ['1.0.11']])
            ->assertRedirect('/admin/pages/updates');

        $this->assertFalse($this->updater->busy());
    }

    public function test_scheduler_spawns_the_update_only_when_one_is_queued(): void
    {
        $event = collect(app(Schedule::class)->events())
            ->first(fn ($e) => str_contains((string) $e->command, 'yurba:update'));

        $this->assertFalse($event->filtersPass($this->app));

        $this->updater->request('1.0.11');

        $this->assertTrue($event->filtersPass($this->app));
    }

    public function test_only_one_update_at_a_time(): void
    {
        $this->assertTrue($this->updater->request('1.0.11'));
        $this->assertFalse($this->updater->request('1.0.11'));
    }

    public function test_development_install_is_never_updated_from_the_panel(): void
    {
        FakeUpdateChecker::$version = 'dev-main';
        $this->updater->heartbeat();

        $this->update();

        $this->assertFalse($this->updater->busy());
    }

    public function test_updates_gate_hides_the_page(): void
    {
        Yurba::authorizeUpdatesUsing(fn () => false);

        $this->actingAs($this->admin())->get('/admin/pages/updates')->assertNotFound();
    }

    public function test_poll_returns_status_and_log(): void
    {
        $this->updater->request('1.0.11');

        $this->actingAs($this->admin())
            ->getJson('/admin/pages/updates?poll=1')
            ->assertOk()
            ->assertJson(['status' => 'queued', 'log' => []]);
    }

    public function test_a_run_that_died_is_marked_failed(): void
    {
        $this->updater->request('1.0.11');
        file_put_contents($this->updater->path(), json_encode(['status' => 'running', 'log' => []]));

        $this->assertFalse($this->updater->runQueued());
        $this->assertSame('failed', $this->updater->state()['status']);
    }
}
