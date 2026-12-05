<?php

namespace Yurba\Cmf\Tests\Feature;

use Yurba\Cmf\Settings\Store;
use Yurba\Cmf\Tests\TestCase;

class SettingsTest extends TestCase
{
    public function test_page_refused_by_can_view_is_forbidden(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/settings/secret')->assertForbidden();
        $this->actingAs($admin)->put('/admin/settings/secret', ['secret_key' => 'x'])->assertForbidden();

        $this->assertNull(Store::get('secret_key'));
    }

    public function test_store_rereads_a_file_changed_by_another_process(): void
    {
        Store::set('panel_brand', 'One');
        $this->assertSame('One', Store::get('panel_brand'));

        $path = storage_path('app/yurba-settings.json');
        file_put_contents($path, json_encode(['panel_brand' => 'Two, changed elsewhere']));

        $this->assertSame('Two, changed elsewhere', Store::get('panel_brand'));
    }

    // another worker's setMany() in the same second, same size: only the inode differs
    public function test_store_rereads_a_same_size_save_from_another_worker(): void
    {
        Store::set('panel_brand', 'One');
        $this->assertSame('One', Store::get('panel_brand'));

        $path = storage_path('app/yurba-settings.json');
        $tmp = $path.'.other.tmp';
        file_put_contents($tmp, str_replace('One', 'Two', (string) file_get_contents($path)));
        touch($tmp, filemtime($path));
        rename($tmp, $path);

        $this->assertSame('Two', Store::get('panel_brand'));
    }
}
