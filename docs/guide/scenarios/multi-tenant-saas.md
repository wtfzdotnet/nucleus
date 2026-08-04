# Scenario: Multi-Tenant Enterprise SaaS

This scenario demonstrates an enterprise SaaS configuration pipeline combining **Sodium AEAD Encryption**, **PSR-16 Tag-Aware Caching**, **PSR-14 Event Dispatching**, and **PSR-3 Audit Logging**.

```php
use Wtfzdotnet\Nucleus\Audit\ArrayAuditLogger;
use Wtfzdotnet\Nucleus\Cache\ArrayCache;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Encryption\ArrayKeyProvider;
use Wtfzdotnet\Nucleus\Encryption\Encryptor;
use Wtfzdotnet\Nucleus\Encryption\Key;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Provider\AuditingWriter;
use Wtfzdotnet\Nucleus\Provider\CachingProvider;
use Wtfzdotnet\Nucleus\Provider\CachingWriter;
use Wtfzdotnet\Nucleus\Provider\EncryptingProvider;
use Wtfzdotnet\Nucleus\Provider\EncryptingWriter;
use Wtfzdotnet\Nucleus\Provider\EventDispatchingWriter;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

// Encryption key setup
$key = new Key('saas-key-1', random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES));
$keyProvider = new ArrayKeyProvider([$key], 'saas-key-1');
$encryptor = new Encryptor($keyProvider);

// Sensitive Setting Definition
$registry = new SettingRegistry();
$apiSecretDef = new SettingDefinition('api.token_value', 'API Key Token', new StringSetting());
$apiSecretDef->setSensitive(true);
$registry->add($apiSecretDef);

$backingStore = new ArrayProvider(new Records([]));
$cache = new ArrayCache();
$auditLogger = new ArrayAuditLogger();

// Full Composition Stack
$writer = new AuditingWriter(
    new EventDispatchingWriter(
        new EncryptingWriter(
            new CachingWriter($backingStore, $cache),
            $registry,
            $encryptor
        ),
        $psr14Dispatcher
    ),
    $auditLogger,
    $registry
);

$provider = new EncryptingProvider(
    new CachingProvider($backingStore, $cache),
    $registry,
    $encryptor
);

// Save secret
$writer->save(['scope' => 'org_acme', 'setting' => 'api.token_value', 'value' => 'secret_token_12345']);

// 1. Backing database holds ENCRYPTED ciphertext ("ncenc1:...")
// 2. Audit log holds REDACTED value ("***REDACTED***")
// 3. PSR-14 Event is dispatched
// 4. Reading via Provider decrypts value cleanly ("secret_token_12345")
```
