<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Setting;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Setting\FloatSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class FloatSettingTest extends TestCase
{
    public function testGetType(): void
    {
        self::assertSame('float', (new FloatSetting())->getType());
    }
}
