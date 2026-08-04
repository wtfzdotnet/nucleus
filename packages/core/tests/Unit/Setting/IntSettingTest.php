<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Setting;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Setting\IntSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class IntSettingTest extends TestCase
{
    public function testGetType(): void
    {
        self::assertSame('int', (new IntSetting())->getType());
    }
}
