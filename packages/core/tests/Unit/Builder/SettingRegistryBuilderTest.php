<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Builder;

use PHPUnit\Framework\TestCase;
use RuntimeException;
use Wtfzdotnet\Nucleus\Builder\SettingRegistryBuilder;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class SettingRegistryBuilderTest extends TestCase
{
    public function testAddThenCompile(): void
    {
        $builder = new SettingRegistryBuilder();
        $definition = new SettingDefinition('id', 'Label', new StringSetting());

        $result = $builder->addSetting($definition);
        self::assertSame($builder, $result);

        $registry = $builder->compile();

        self::assertTrue($registry->has('id'));
        self::assertSame($definition, $registry->get('id'));
    }

    public function testAddAfterCompileThrows(): void
    {
        $builder = new SettingRegistryBuilder();
        $builder->compile();

        $this->expectException(RuntimeException::class);
        $builder->addSetting(new SettingDefinition('id', 'Label', new StringSetting()));
    }

    public function testDoubleCompileThrows(): void
    {
        $builder = new SettingRegistryBuilder();
        $builder->compile();

        $this->expectException(RuntimeException::class);
        $builder->compile();
    }
}
