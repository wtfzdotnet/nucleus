<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Registry;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Definition\FeatureFlagDefinition;
use Wtfzdotnet\Nucleus\Exception\Registry\DuplicateDefinition;
use Wtfzdotnet\Nucleus\Registry\FeatureFlagRegistry;
use Wtfzdotnet\Nucleus\Setting\BooleanSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class FeatureFlagRegistryTest extends TestCase
{
    public function testAddGetHas(): void
    {
        $registry = new FeatureFlagRegistry();
        $definition = new FeatureFlagDefinition('id', 'Label', new BooleanSetting());

        self::assertFalse($registry->has('id'));
        self::assertNull($registry->get('id'));

        $registry->add($definition);

        self::assertTrue($registry->has('id'));
        self::assertSame($definition, $registry->get('id'));
        self::assertSame(['id' => $definition], $registry->all());
    }

    public function testAddDuplicateThrows(): void
    {
        $registry = new FeatureFlagRegistry();
        $registry->add(new FeatureFlagDefinition('id', 'Label', new BooleanSetting()));

        $this->expectException(DuplicateDefinition::class);
        $registry->add(new FeatureFlagDefinition('id', 'Label', new BooleanSetting()));
    }
}
