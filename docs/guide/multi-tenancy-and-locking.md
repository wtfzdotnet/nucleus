# Multi-Tenancy & Locked Settings

## Scope Ancestry Chains

Scopes extend `BaseScope` and define parent-child relationships (`Global -> Website -> Store -> User`).

`OrderedScopes::fromLeafScope($leafScope)` automatically builds the ancestry chain by walking parent pointers up to the root:

```php
$global = new GlobalScope();
$website = new WebsiteScope($global);
$store = new StoreScope($website);

// Automatically constructs ordered hierarchy ['store', 'website', 'global']
$orderedScopes = OrderedScopes::fromLeafScope($store);
```

## Parent-Enforced Locked Settings (`LockedScopeResolver`)

In enterprise multi-tenancy (e.g. Magento webshops or multi-tenant SaaS), headquarters or system administrators often need to **lock** a setting to prevent child scopes from overriding it.

When storing a record with `'locked' => true`, `LockedScopeResolver` prioritizes top-down parent enforcement over leaf-first overrides:

```php
use Wtfzdotnet\Nucleus\Resolver\LockedScopeResolver;

$provider->save(['scope' => 'global', 'setting' => 'tax.rate', 'value' => 21.0, 'locked' => true]);
$provider->save(['scope' => 'store_nl', 'setting' => 'tax.rate', 'value' => 15.0]);

$resolver = new LockedScopeResolver($provider);
$res = $resolver->resolve('tax.rate', $contexts);

// Returns 21.0 (Global scope locked setting prevents Dutch Store View override!)
$value = $res->getValue(); 
```
