<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Setting;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Setting\BooleanSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class BooleanSettingTest extends TestCase
{
    public function testGetType(): void
    {
        self::assertSame('boolean', (new BooleanSetting())->getType());
    }
}
