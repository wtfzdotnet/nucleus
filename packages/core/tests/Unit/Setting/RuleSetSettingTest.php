<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Setting;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Setting\RuleSetSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class RuleSetSettingTest extends TestCase
{
    public function testGetType(): void
    {
        self::assertSame('ruleset', (new RuleSetSetting())->getType());
    }
}
