<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Definition;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Provider\Writer;
use Wtfzdotnet\Nucleus\Scope\DefaultScope;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class SettingDefinitionTest extends TestCase
{
    public function testConstructionWithoutScopeDoesNotThrow(): void
    {
        $definition = new SettingDefinition('id', 'Label', new StringSetting());

        self::assertSame('id', $definition->getIdentifier());
        self::assertSame('Label', $definition->getLabel());
        self::assertNull($definition->getScope());
    }

    public function testCommentAndHelpDefaultToNullBeforeAnySetterCall(): void
    {
        $definition = new SettingDefinition('id', 'Label', new StringSetting());

        self::assertNull($definition->getComment());
        self::assertNull($definition->getHelp());
    }

    public function testFluentSetters(): void
    {
        $definition = new SettingDefinition('id', 'Label', new StringSetting());
        $scope = new DefaultScope();
        $writer = $this->createMock(Writer::class);

        $result = $definition
            ->setIdentifier('other')
            ->setLabel('Other label')
            ->setComment('a comment')
            ->setHelp('some help')
            ->setScope($scope)
            ->setWriter($writer)
            ->setSensitive(true)
        ;

        self::assertSame($definition, $result);
        self::assertSame('other', $definition->getIdentifier());
        self::assertSame('Other label', $definition->getLabel());
        self::assertSame('a comment', $definition->getComment());
        self::assertSame('some help', $definition->getHelp());
        self::assertSame($scope, $definition->getScope());
        self::assertSame($writer, $definition->getWriter());
        self::assertTrue($definition->isSensitive());
    }

    public function testSensitiveDefaultsToFalse(): void
    {
        $definition = new SettingDefinition('id', 'Label', new StringSetting());

        self::assertFalse($definition->isSensitive());
    }

    public function testWriterDefaultsToNull(): void
    {
        $definition = new SettingDefinition('id', 'Label', new StringSetting());

        self::assertNull($definition->getWriter());
    }

    public function testDependsDefaultsToEmptyCollection(): void
    {
        $definition = new SettingDefinition('id', 'Label', new StringSetting());

        self::assertCount(0, $definition->getDepends());
    }
}
