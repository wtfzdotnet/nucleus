<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Collection\OrderedScopes;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Collection\Resolvers;
use Wtfzdotnet\Nucleus\Context\LocaleContext;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Resolver\OrderedScopeResolver;
use Wtfzdotnet\Nucleus\Scope\DefaultScope;
use Wtfzdotnet\Nucleus\Scope\NamedScope;
use Wtfzdotnet\Nucleus\Scope\Scope;
use Wtfzdotnet\Nucleus\Service\ConfigurationService;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

// Scopes per locale
class LocaleScope extends NamedScope
{
    public function __construct(string $locale, ?Scope $parentScope = null)
    {
        parent::__construct('locale_' . $locale, 'Locale ' . $locale, $parentScope);
    }
}

echo "=== Nucleus Example 3: Locale-Sensitive Internationalized Settings ===\n\n";

$registry = new SettingRegistry();

$policyDef = new SettingDefinition('legal.refund_policy', 'Refund Policy Text', new StringSetting());
$registry->add($policyDef);

$storage = new ArrayProvider(new Records([]));

$defaultScope = new DefaultScope();
$nlScope = new LocaleScope('nl_NL', $defaultScope);
$deScope = new LocaleScope('de_DE', $defaultScope);
$enScope = new LocaleScope('en_US', $defaultScope);

$policyDef->setWriter($storage);

// Seed localized policies
$storage->save(['scope' => 'default', 'setting' => 'legal.refund_policy', 'value' => 'Default 30-day money back guarantee.']);
$storage->save(['scope' => 'locale_nl_NL', 'setting' => 'legal.refund_policy', 'value' => '14 dagen bedenktijd volgens Nederlands recht.']);
$storage->save(['scope' => 'locale_de_DE', 'setting' => 'legal.refund_policy', 'value' => '14 Tage Widerrufsrecht nach deutschem Recht.']);

// 1. Resolve for Dutch Locale context
$nlResolver = new OrderedScopeResolver($storage, new OrderedScopes([$nlScope, $defaultScope]));
$policyDef->setResolvers(new Resolvers([$nlResolver]));

$service = new ConfigurationService($registry);

echo "--- Resolving Refund Policy for Dutch Locale (nl_NL) ---\n";
$resNL = $service->get('legal.refund_policy');
echo "Policy Text: " . $resNL->getValue() . "\n";
echo "Matched Scope: " . $resNL->getMatchedScope()->getIdentifier() . "\n\n";

// 2. Resolve for German Locale context
$deResolver = new OrderedScopeResolver($storage, new OrderedScopes([$deScope, $defaultScope]));
$policyDef->setResolvers(new Resolvers([$deResolver]));

echo "--- Resolving Refund Policy for German Locale (de_DE) ---\n";
$resDE = $service->get('legal.refund_policy');
echo "Policy Text: " . $resDE->getValue() . "\n";
echo "Matched Scope: " . $resDE->getMatchedScope()->getIdentifier() . "\n\n";

// 3. Resolve for Unmatched / French Locale context (Falls back to default scope)
$frScope = new LocaleScope('fr_FR', $defaultScope);
$frResolver = new OrderedScopeResolver($storage, new OrderedScopes([$frScope, $defaultScope]));
$policyDef->setResolvers(new Resolvers([$frResolver]));

echo "--- Resolving Refund Policy for French Locale (fr_FR) (Fallback to Default) ---\n";
$resFR = $service->get('legal.refund_policy');
echo "Policy Text: " . $resFR->getValue() . "\n";
echo "Matched Scope: " . $resFR->getMatchedScope()->getIdentifier() . "\n";
