<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Setting;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class StringSettingTest extends TestCase
{
    public function testGetType(): void
    {
        self::assertSame('string', (new StringSetting())->getType());
    }
}
