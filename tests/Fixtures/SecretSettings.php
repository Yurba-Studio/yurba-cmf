<?php

namespace Yurba\Cmf\Tests\Fixtures;

use Yurba\Cmf\Fields\Text;
use Yurba\Cmf\Settings\SettingsPage;

class SecretSettings extends SettingsPage
{
    public function fields(): array
    {
        return [Text::make('secret_key')];
    }

    public function canView($user = null): bool
    {
        return false;
    }
}
