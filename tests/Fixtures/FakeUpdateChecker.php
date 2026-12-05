<?php

namespace Yurba\Cmf\Tests\Fixtures;

use Yurba\Cmf\Updates\UpdateChecker;

// the package under test is the root package, so its real version is dev-*
class FakeUpdateChecker extends UpdateChecker
{
    public static string $version = '1.0.10';

    public function current(): ?string
    {
        return static::$version;
    }

    protected function installedFromPath(): bool
    {
        return false;
    }
}
