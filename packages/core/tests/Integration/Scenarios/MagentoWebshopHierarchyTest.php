<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Integration\Scenarios;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Collection\OrderedScopes;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Context\OrderedScopesContext;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Resolver\LockedScopeResolver;
use Wtfzdotnet\Nucleus\Scope\BaseScope;
use Wtfzdotnet\Nucleus\Setting\FloatSetting;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

final class GlobalScope extends BaseScope
{
    public function getIdentifier(): string
    {
        return 'global';
    }

    public function getLabel(): string
    {
        return 'Global Default';
    }

    public function getTranslationKey(): string
    {
        return 'scope.global';
    }
}

final class WebsiteScope extends BaseScope
{
    public function __construct(GlobalScope $parent)
    {
        $this->parentScope = $parent;
    }

    public function getIdentifier(): string
    {
        return 'website_eu';
    }

    public function getLabel(): string
    {
        return 'EU Website';
    }

    public function getTranslationKey(): string
    {
        return 'scope.website';
    }
}

final class StoreScope extends BaseScope
{
    public function __construct(WebsiteScope $parent)
    {
        $this->parentScope = $parent;
    }

    public function getIdentifier(): string
    {
        return 'store_nl';
    }

    public function getLabel(): string
    {
        return 'Dutch Store View';
    }

    public function getTranslationKey(): string
    {
        return 'scope.store';
    }
}

/**
 * @internal
 *
 * @coversNothing
 */
final class MagentoWebshopHierarchyTest extends TestCase
{
    public function testMagentoStyleHierarchyOverridesAndLockedCorporatePolicy(): void
    {
        $globalScope = new GlobalScope();
        $websiteScope = new WebsiteScope($globalScope);
        $storeScope = new StoreScope($websiteScope);

        $registry = new SettingRegistry();

        $currencyDef = new SettingDefinition('webshop.currency', 'Base Currency', new StringSetting());
        $taxRateDef = new SettingDefinition('tax.rate', 'Corporate Tax Rate', new FloatSetting());
        $registry->add($currencyDef);
        $registry->add($taxRateDef);

        $provider = new ArrayProvider(new Records([
            // Global defaults
            ['scope' => 'global', 'setting' => 'webshop.currency', 'value' => 'USD'],
            ['scope' => 'global', 'setting' => 'tax.rate', 'value' => 21.0, 'locked' => true],

            // EU Website override
            ['scope' => 'website_eu', 'setting' => 'webshop.currency', 'value' => 'EUR'],

            // Dutch Store View attempts to override tax rate
            ['scope' => 'store_nl', 'setting' => 'tax.rate', 'value' => 15.0],
        ]));

        $resolver = new LockedScopeResolver($provider);
        $orderedScopes = OrderedScopes::fromLeafScope($storeScope);
        $contexts = new Contexts([new OrderedScopesContext($orderedScopes)]);

        // 1. Currency resolves to 'EUR' (Website override beats Global)
        $resCurrency = $resolver->resolve('webshop.currency', $contexts);
        self::assertTrue($resCurrency->isResolved());
        self::assertSame('EUR', $resCurrency->getValue());

        // 2. Tax Rate resolves to 21.0 (Global scope locked setting prevents Dutch Store View override!)
        $resTax = $resolver->resolve('tax.rate', $contexts);
        self::assertTrue($resTax->isResolved());
        self::assertSame(21.0, $resTax->getValue());
        self::assertSame('global', $resTax->getMatchedScope()->getIdentifier());
    }
}
