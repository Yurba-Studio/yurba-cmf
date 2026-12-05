<?php

namespace Yurba\Cmf\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Yurba\Cmf\Updates\UpdateChecker;

class UpdateCheckerTest extends TestCase
{
    public function test_picks_the_newest_stable_release_of_the_same_major(): void
    {
        $versions = ['1.0.9', '1.0.11', 'v1.2.0', '1.3.0-beta1', '2.0.0', 'dev-main'];

        $this->assertSame('v1.2.0', UpdateChecker::pick($versions, '1.0.10'));
        $this->assertNull(UpdateChecker::pick($versions, 'v2.0.0'));
    }

    public function test_nothing_when_up_to_date_or_not_a_release(): void
    {
        $this->assertNull(UpdateChecker::pick(['1.0.9', '1.0.10'], '1.0.10'));
        $this->assertNull(UpdateChecker::pick(['1.0.11'], 'dev-main'));
    }

    public function test_release_format(): void
    {
        $this->assertTrue(UpdateChecker::isRelease('1.0.10'));
        $this->assertTrue(UpdateChecker::isRelease('v1.0.10'));
        $this->assertFalse(UpdateChecker::isRelease('1.0.x-dev'));
        $this->assertFalse(UpdateChecker::isRelease('1.0.0-RC1'));
    }
}
