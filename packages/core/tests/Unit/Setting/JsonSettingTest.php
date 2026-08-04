<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Setting;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Setting\JsonSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class JsonSettingTest extends TestCase
{
    public function testGetType(): void
    {
        self::assertSame('json', (new JsonSetting())->getType());
    }
}
