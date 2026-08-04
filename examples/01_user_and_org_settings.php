<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Wtfzdotnet\Nucleus\Cache\ArrayCache;
use Wtfzdotnet\Nucleus\Collection\OrderedScopes;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Collection\Resolvers;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Encryption\ArrayKeyProvider;
use Wtfzdotnet\Nucleus\Encryption\Encryptor;
use Wtfzdotnet\Nucleus\Encryption\Key;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Provider\CachingProvider;
use Wtfzdotnet\Nucleus\Provider\CachingWriter;
use Wtfzdotnet\Nucleus\Provider\EncryptingProvider;
use Wtfzdotnet\Nucleus\Provider\EncryptingWriter;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Resolver\OrderedScopeResolver;
use Wtfzdotnet\Nucleus\Scope\DefaultScope;
use Wtfzdotnet\Nucleus\Scope\NamedScope;
use Wtfzdotnet\Nucleus\Scope\Scope;
use Wtfzdotnet\Nucleus\Service\ConfigurationService;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

// Define custom Organization and User scopes
class OrgScope extends NamedScope
{
    public function __construct(?Scope $parentScope = null)
    {
        parent::__construct('org', 'Organization', $parentScope);
    }
}

class UserScope extends NamedScope
{
    public function __construct(?Scope $parentScope = null)
    {
        parent::__construct('user', 'User', $parentScope);
    }
}

echo "=== Nucleus Example 1: User & Organization Hierarchical Settings with Encryption ===\n\n";

// 1. Setup Encryption Keys
$masterKey = new Key('key-2026-v1', random_bytes(32));
$keyProvider = new ArrayKeyProvider([$masterKey], 'key-2026-v1');
$encryptor = new Encryptor($keyProvider);

// 2. Setup Setting Definitions in Registry
$registry = new SettingRegistry();

$themeDef = new SettingDefinition('ui.theme', 'UI Theme', new StringSetting());
$registry->add($themeDef);

$apiKeyDef = new SettingDefinition('integration.api_key', 'Org Third-Party API Key', new StringSetting());
$apiKeyDef->setSensitive(true); // Encrypted at rest
$registry->add($apiKeyDef);

// 3. Setup Hexagonal Storage Ports with Caching & Encryption Decorators
// CAUTION: CachingProvider wraps raw storage; EncryptingProvider wraps CachingProvider
$storage = new ArrayProvider(new Records([]));
$cache = new ArrayCache();

$cachingProvider = new CachingProvider($storage, $cache, 300);
$encryptingProvider = new EncryptingProvider($cachingProvider, $registry, $encryptor);

$cachingWriter = new CachingWriter($storage, $cache);
$encryptingWriter = new EncryptingWriter($cachingWriter, $registry, $encryptor);

// Attach writer to definitions
$themeDef->setWriter($encryptingWriter);
$apiKeyDef->setWriter($encryptingWriter);

// 4. Setup Resolver Pipeline (Default Scope -> Org Scope -> User Scope)
$defaultScope = new DefaultScope();
$orgScope = new OrgScope($defaultScope);
$userScope = new UserScope($orgScope);

$orderedScopes = new OrderedScopes([$userScope, $orgScope, $defaultScope]);

$resolver = new OrderedScopeResolver(
    $encryptingProvider,
    $orderedScopes
);

// Attach resolver to definitions
$themeDef->setResolvers(new Resolvers([$resolver]));
$apiKeyDef->setResolvers(new Resolvers([$resolver]));

$service = new ConfigurationService($registry);

// 5. Populate Data
echo "Writing initial configuration values...\n";
$service->set('ui.theme', 'light', $defaultScope);
$service->set('ui.theme', 'dark-org-brand', $orgScope);
$service->set('integration.api_key', 'secret_org_api_token_xyz987', $orgScope);
$service->set('integration.api_key', 'secret_user_override_token_abc123', $userScope);

// 6. Resolve Settings Across Scopes
echo "\n--- Resolving 'ui.theme' ---\n";
$themeRes = $service->get('ui.theme');
echo "Resolved Theme Value: " . $themeRes->getValue() . " (Scope: " . ($themeRes->getMatchedScope() ? $themeRes->getMatchedScope()->getIdentifier() : 'none') . ")\n";

echo "\n--- Resolving 'integration.api_key' (Sensitive / Encrypted) ---\n";
$apiRes = $service->get('integration.api_key');
echo "Resolved API Key (Decrypted): " . $apiRes->getValue() . " (Scope: " . ($apiRes->getMatchedScope() ? $apiRes->getMatchedScope()->getIdentifier() : 'none') . ")\n";

// 7. Audit Log Output (Sensitive values are redacted automatically)
echo "\n--- Audit Log Representation ---\n";
print_r($apiRes->toAuditArray());

// 8. Inspect Raw Underlying Storage (Proves ciphertext is stored at rest)
echo "\n--- Inspecting Underlying Storage Rows directly ---\n";
$rawRecords = $storage->find(Criteria::create());
foreach ($rawRecords as $rec) {
    echo sprintf("[%s] %s => %s\n", $rec['scope'], $rec['setting'], substr((string) $rec['value'], 0, 45) . '...');
}
