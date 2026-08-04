<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Service;

use LogicException;
use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Collection\Depends;
use Wtfzdotnet\Nucleus\Collection\Options;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Collection\Resolvers;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Definition\Dependency;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Exception\Service\SettingNotRegistered;
use Wtfzdotnet\Nucleus\Exception\Service\SettingNotWritable;
use Wtfzdotnet\Nucleus\Option\Option;
use Wtfzdotnet\Nucleus\Option\OptionProvider;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Resolver\SpecificScopeResolver;
use Wtfzdotnet\Nucleus\Scope\DefaultScope;
use Wtfzdotnet\Nucleus\Scope\SystemScope;
use Wtfzdotnet\Nucleus\Service\ConfigurationService;
use Wtfzdotnet\Nucleus\Setting\BooleanSetting;
use Wtfzdotnet\Nucleus\Setting\SelectSetting;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class ConfigurationServiceTest extends TestCase
{
    public function testGetWalksResolversInOrderAndReturnsResolvedSetting(): void
    {
        $provider = new ArrayProvider(new Records([
            ['scope' => 'default', 'setting' => 'x', 'value' => 'y'],
        ]));

        $resolverThatAbstains = new SpecificScopeResolver($provider, new SystemScope());
        $resolverThatResolves = new SpecificScopeResolver($provider, new DefaultScope());

        $definition = (new SettingDefinition('x', 'X', new StringSetting()))
            ->setResolvers(new Resolvers([$resolverThatAbstains, $resolverThatResolves]))
        ;

        $registry = new SettingRegistry();
        $registry->add($definition);

        $service = new ConfigurationService($registry);
        $resolved = $service->get('x');

        self::assertNotNull($resolved);
        self::assertTrue($resolved->wasResolved());
        self::assertEquals('y', $resolved->getValue());
        self::assertSame($resolverThatResolves, $resolved->getResolvedBy());
        self::assertEquals([$resolverThatAbstains], $resolved->getAttemptedResolvers());
    }

    public function testGetOnUnregisteredIdentifierReturnsNull(): void
    {
        $service = new ConfigurationService(new SettingRegistry());

        self::assertNull($service->get('nope'));
    }

    public function testSetWritesThroughWriterAndSubsequentGetSeesIt(): void
    {
        $provider = new ArrayProvider(new Records());
        $resolver = new SpecificScopeResolver($provider, new DefaultScope());

        $definition = (new SettingDefinition('x', 'X', new StringSetting()))
            ->setResolvers(new Resolvers([$resolver]))
            ->setWriter($provider)
        ;

        $registry = new SettingRegistry();
        $registry->add($definition);

        $service = new ConfigurationService($registry);
        $service->set('x', 'written-value', new DefaultScope());

        $resolved = $service->get('x');

        self::assertEquals('written-value', $resolved->getValue());
    }

    public function testSetThrowsWhenNoWriterConfigured(): void
    {
        $definition = new SettingDefinition('x', 'X', new StringSetting());
        $registry = new SettingRegistry();
        $registry->add($definition);

        $service = new ConfigurationService($registry);

        $this->expectException(SettingNotWritable::class);
        $service->set('x', 'v', new DefaultScope());
    }

    public function testSetThrowsWhenIdentifierNotRegistered(): void
    {
        $service = new ConfigurationService(new SettingRegistry());

        $this->expectException(SettingNotRegistered::class);
        $service->set('nope', 'v', new DefaultScope());
    }

    public function testGetOptionsForDelegatesToOptionProvider(): void
    {
        $options = new Options([new Option('a', 'A')]);
        $optionProvider = $this->createMock(OptionProvider::class);
        $optionProvider->method('getOptions')->willReturn($options);

        $definition = new SettingDefinition('x', 'X', new SelectSetting($optionProvider));
        $registry = new SettingRegistry();
        $registry->add($definition);

        $service = new ConfigurationService($registry);

        self::assertSame($options, $service->getOptionsFor('x'));
    }

    public function testGetOptionsForThrowsOnNonSelectType(): void
    {
        $definition = new SettingDefinition('x', 'X', new StringSetting());
        $registry = new SettingRegistry();
        $registry->add($definition);

        $service = new ConfigurationService($registry);

        $this->expectException(LogicException::class);
        $service->getOptionsFor('x');
    }

    public function testSensitiveMarkedDefinitionProducesSensitiveResolvedSetting(): void
    {
        $provider = new ArrayProvider(new Records([
            ['scope' => 'default', 'setting' => 'secret', 'value' => 'shh'],
        ]));
        $resolver = new SpecificScopeResolver($provider, new DefaultScope());

        $definition = (new SettingDefinition('secret', 'Secret', new StringSetting()))
            ->setResolvers(new Resolvers([$resolver]))
            ->setSensitive(true)
        ;

        $registry = new SettingRegistry();
        $registry->add($definition);

        $service = new ConfigurationService($registry);
        $resolved = $service->get('secret');

        self::assertTrue($resolved->isSensitive());
    }

    public function testIsSatisfiedIsTrueForEmptyDepends(): void
    {
        $definition = new SettingDefinition('x', 'X', new StringSetting());
        $registry = new SettingRegistry();
        $registry->add($definition);

        $service = new ConfigurationService($registry);

        self::assertTrue($service->isSatisfied('x'));
    }

    public function testIsSatisfiedReflectsReferencedSettingsResolvedValue(): void
    {
        $registry = new SettingRegistry();

        $enabledProvider = new ArrayProvider(new Records([
            ['scope' => 'default', 'setting' => 'enabled', 'value' => true],
        ]));
        $enabledResolver = new SpecificScopeResolver($enabledProvider, new DefaultScope());

        $registry->add(
            (new SettingDefinition('enabled', 'Enabled', new BooleanSetting()))
                ->setResolvers(new Resolvers([$enabledResolver])),
        );

        $depends = new Depends([new Dependency('enabled', Criteria::expr()->eq('value', true))]);

        $registry->add(
            (new SettingDefinition('x', 'X', new StringSetting()))->setDepends($depends),
        );

        $service = new ConfigurationService($registry);

        self::assertTrue($service->isSatisfied('x'));
    }

    public function testIsSatisfiedIsFalseWhenConditionFails(): void
    {
        $registry = new SettingRegistry();

        $enabledProvider = new ArrayProvider(new Records([
            ['scope' => 'default', 'setting' => 'enabled', 'value' => false],
        ]));
        $enabledResolver = new SpecificScopeResolver($enabledProvider, new DefaultScope());

        $registry->add(
            (new SettingDefinition('enabled', 'Enabled', new BooleanSetting()))
                ->setResolvers(new Resolvers([$enabledResolver])),
        );

        $depends = new Depends([new Dependency('enabled', Criteria::expr()->eq('value', true))]);

        $registry->add(
            (new SettingDefinition('x', 'X', new StringSetting()))->setDepends($depends),
        );

        $service = new ConfigurationService($registry);

        self::assertFalse($service->isSatisfied('x'));
    }

    public function testIsSatisfiedThrowsWhenIdentifierNotRegistered(): void
    {
        $service = new ConfigurationService(new SettingRegistry());

        $this->expectException(SettingNotRegistered::class);
        $service->isSatisfied('nope');
    }
}
