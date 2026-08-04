<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Wtfzdotnet\Nucleus\Cache\ArrayCache;
use Wtfzdotnet\Nucleus\Collection\OrderedScopes;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Collection\Resolvers;

use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Provider\CachingProvider;
use Wtfzdotnet\Nucleus\Provider\CachingWriter;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Resolver\OrderedScopeResolver;
use Wtfzdotnet\Nucleus\Scope\DefaultScope;
use Wtfzdotnet\Nucleus\Scope\ViewScope;
use Wtfzdotnet\Nucleus\Scope\WebsiteScope;
use Wtfzdotnet\Nucleus\Service\ConfigurationService;
use Wtfzdotnet\Nucleus\Setting\BooleanSetting;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

echo "=== Nucleus Example 2: Layered Webshop Multi-Channel Settings with PSR-16 Caching ===\n\n";

// 1. Register Webshop Setting Definitions
$registry = new SettingRegistry();

$currencyDef = new SettingDefinition('store.currency', 'Store Currency', new StringSetting());
$checkoutGuestDef = new SettingDefinition('checkout.guest_allowed', 'Allow Guest Checkout', new BooleanSetting());
$registry->add($currencyDef);
$registry->add($checkoutGuestDef);

// 2. Setup Caching Storage Layer
$storage = new ArrayProvider(new Records([]));
$cache = new ArrayCache();

$cachingProvider = new CachingProvider($storage, $cache, 600);
$cachingWriter = new CachingWriter($storage, $cache);

$currencyDef->setWriter($cachingWriter);
$checkoutGuestDef->setWriter($cachingWriter);

// 3. Define Scopes (View -> Website -> Default)
$defaultScope = new DefaultScope();
$websiteScope = new WebsiteScope($defaultScope);
$storeViewScope = new ViewScope($websiteScope);

$orderedScopes = new OrderedScopes([$storeViewScope, $websiteScope, $defaultScope]);
$resolver = new OrderedScopeResolver($cachingProvider, $orderedScopes);

$currencyDef->setResolvers(new Resolvers([$resolver]));
$checkoutGuestDef->setResolvers(new Resolvers([$resolver]));

$service = new ConfigurationService($registry);

// 4. Seed Webshop Hierarchical Settings
echo "Seeding Global, Website, and Store View Settings...\n";
$service->set('store.currency', 'EUR', $defaultScope);
$service->set('store.currency', 'GBP', $websiteScope); // UK Website override

$service->set('checkout.guest_allowed', true, $defaultScope);
$service->set('checkout.guest_allowed', false, $storeViewScope); // B2B Store View override

// 5. First Lookup (Populates PSR-16 Cache)
echo "\n[Lookup 1] Resolving 'store.currency'...\n";
$res1 = $service->get('store.currency');
echo "Resolved Currency: " . $res1->getValue() . " (Matched Scope: " . $res1->getMatchedScope()->getIdentifier() . ")\n";
echo "Cached Entries count: " . count($cache->all()) . "\n";

// 6. Second Lookup (Hits PSR-16 Cache)
echo "\n[Lookup 2] Resolving 'store.currency' again (served from PSR-16 cache)...\n";
$res2 = $service->get('store.currency');
echo "Resolved Currency: " . $res2->getValue() . "\n";

// 7. Write Update (Triggers CachingWriter automatic invalidation)
echo "\nUpdating 'store.currency' for UK Website...\n";
$service->set('store.currency', 'USD', $websiteScope);
echo "Cached Entries count after write invalidation: " . count($cache->all()) . "\n";

// 8. Third Lookup (Re-fetches fresh value)
echo "\n[Lookup 3] Resolving 'store.currency' after update...\n";
$res3 = $service->get('store.currency');
echo "Resolved Currency: " . $res3->getValue() . " (Matched Scope: " . $res3->getMatchedScope()->getIdentifier() . ")\n";
