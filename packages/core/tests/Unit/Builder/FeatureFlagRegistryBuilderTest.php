<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Builder;

use PHPUnit\Framework\TestCase;
use RuntimeException;
use Wtfzdotnet\Nucleus\Builder\FeatureFlagRegistryBuilder;
use Wtfzdotnet\Nucleus\Definition\FeatureFlagDefinition;
use Wtfzdotnet\Nucleus\Setting\BooleanSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class FeatureFlagRegistryBuilderTest extends TestCase
{
    public function testAddThenCompile(): void
    {
        $builder = new FeatureFlagRegistryBuilder();
        $definition = new FeatureFlagDefinition('id', 'Label', new BooleanSetting());

        $result = $builder->addFeatureFlag($definition);
        self::assertSame($builder, $result);

        $registry = $builder->compile();

        self::assertTrue($registry->has('id'));
        self::assertSame($definition, $registry->get('id'));
    }

    public function testAddAfterCompileThrows(): void
    {
        $builder = new FeatureFlagRegistryBuilder();
        $builder->compile();

        $this->expectException(RuntimeException::class);
        $builder->addFeatureFlag(new FeatureFlagDefinition('id', 'Label', new BooleanSetting()));
    }

    public function testDoubleCompileThrows(): void
    {
        $builder = new FeatureFlagRegistryBuilder();
        $builder->compile();

        $this->expectException(RuntimeException::class);
        $builder->compile();
    }
}
