<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Registry;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Exception\Registry\DuplicateDefinition;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class SettingRegistryTest extends TestCase
{
    public function testAddGetHas(): void
    {
        $registry = new SettingRegistry();
        $definition = new SettingDefinition('id', 'Label', new StringSetting());

        self::assertFalse($registry->has('id'));
        self::assertNull($registry->get('id'));

        $registry->add($definition);

        self::assertTrue($registry->has('id'));
        self::assertSame($definition, $registry->get('id'));
        self::assertSame(['id' => $definition], $registry->all());
    }

    public function testAddDuplicateThrows(): void
    {
        $registry = new SettingRegistry();
        $registry->add(new SettingDefinition('id', 'Label', new StringSetting()));

        $this->expectException(DuplicateDefinition::class);
        $registry->add(new SettingDefinition('id', 'Label', new StringSetting()));
    }
}
