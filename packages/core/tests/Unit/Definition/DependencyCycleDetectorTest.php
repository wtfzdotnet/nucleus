<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Definition;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Definition\Dependency;
use Wtfzdotnet\Nucleus\Definition\DependencyCycleDetector;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class DependencyCycleDetectorTest extends TestCase
{
    public function testDetectsNoCycleInAcyclicGraph(): void
    {
        $registry = new SettingRegistry();

        $defA = new SettingDefinition('a', 'A', new StringSetting());
        $defB = new SettingDefinition('b', 'B', new StringSetting());
        $defB->getDepends()->add(new Dependency('a', Criteria::expr()->eq('a', '1')));

        $registry->add($defA);
        $registry->add($defB);

        $detector = new DependencyCycleDetector();
        self::assertNull($detector->detectCycle($registry));
    }

    public function testDetectsCycleInCircularGraph(): void
    {
        $registry = new SettingRegistry();

        $defA = new SettingDefinition('a', 'A', new StringSetting());
        $defB = new SettingDefinition('b', 'B', new StringSetting());

        // a depends on b, b depends on a!
        $defA->getDepends()->add(new Dependency('b', Criteria::expr()->eq('b', '1')));
        $defB->getDepends()->add(new Dependency('a', Criteria::expr()->eq('a', '1')));

        $registry->add($defA);
        $registry->add($defB);

        $detector = new DependencyCycleDetector();
        $cycle = $detector->detectCycle($registry);

        self::assertNotNull($cycle);
        self::assertContains('a', $cycle);
        self::assertContains('b', $cycle);
    }
}
