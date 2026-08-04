# Scenario: Magento-Style Webshop Hierarchy

This scenario demonstrates a 4-tier e-commerce scope hierarchy (`Global -> Website -> Store -> Store View`) with scope overrides and parent-locked corporate tax policies.

```php
use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Collection\OrderedScopes;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Context\OrderedScopesContext;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Resolver\LockedScopeResolver;
use Wtfzdotnet\Nucleus\Setting\FloatSetting;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

// Scopes & Registry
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
$currency = $resolver->resolve('webshop.currency', $contexts)->getValue(); // "EUR"

// 2. Tax Rate resolves to 21.0 (Global scope locked setting prevents Dutch Store View override!)
$taxRate = $resolver->resolve('tax.rate', $contexts)->getValue(); // 21.0
```
