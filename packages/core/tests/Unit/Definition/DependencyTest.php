<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Definition;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Definition\Dependency;

/**
 * @internal
 *
 * @coversNothing
 */
final class DependencyTest extends TestCase
{
    public function testGetters(): void
    {
        $condition = Criteria::expr()->eq('value', true);
        $dependency = new Dependency('payment_method.enabled', $condition);

        self::assertSame('payment_method.enabled', $dependency->getSettingIdentifier());
        self::assertSame($condition, $dependency->getCondition());
    }
}
