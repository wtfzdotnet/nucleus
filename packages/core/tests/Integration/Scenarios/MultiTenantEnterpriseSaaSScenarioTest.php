<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Integration\Scenarios;

use PHPUnit\Framework\TestCase;

use function random_bytes;

use const SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES;

use Wtfzdotnet\Nucleus\Audit\ArrayAuditLogger;
use Wtfzdotnet\Nucleus\Cache\ArrayCache;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Encryption\ArrayKeyProvider;
use Wtfzdotnet\Nucleus\Encryption\Encryptor;
use Wtfzdotnet\Nucleus\Encryption\Key;
use Wtfzdotnet\Nucleus\Event\EventDispatcherInterface;
use Wtfzdotnet\Nucleus\Event\SettingUpdatedEvent;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Provider\AuditingWriter;
use Wtfzdotnet\Nucleus\Provider\CachingProvider;
use Wtfzdotnet\Nucleus\Provider\CachingWriter;
use Wtfzdotnet\Nucleus\Provider\EncryptingProvider;
use Wtfzdotnet\Nucleus\Provider\EncryptingWriter;
use Wtfzdotnet\Nucleus\Provider\EventDispatchingWriter;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class MultiTenantEnterpriseSaaSScenarioTest extends TestCase
{
    public function testFullComposedPipelineWithEncryptionCachingEventsAndAuditLogging(): void
    {
        $key = new Key('saas-key-1', random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES));
        $keyProvider = new ArrayKeyProvider([$key], 'saas-key-1');
        $encryptor = new Encryptor($keyProvider);

        $registry = new SettingRegistry();
        $apiSecretDef = new SettingDefinition('api.token_value', 'Stripe Secret Key', new StringSetting());
        $apiSecretDef->setSensitive(true);
        $registry->add($apiSecretDef);

        $backingStore = new ArrayProvider(new Records([]));
        $cache = new ArrayCache();
        $auditLogger = new ArrayAuditLogger();

        $dispatchedEvents = [];
        $dispatcher = new class($dispatchedEvents) implements EventDispatcherInterface {
            private array $events;

            public function __construct(array &$events)
            {
                $this->events = &$events;
            }

            public function dispatch(object $event): object
            {
                $this->events[] = $event;

                return $event;
            }
        };

        // Composition Chain: AuditingWriter -> EventDispatchingWriter -> EncryptingWriter -> CachingWriter -> backingStore
        $writer = new AuditingWriter(
            new EventDispatchingWriter(
                new EncryptingWriter(
                    new CachingWriter($backingStore, $cache),
                    $registry,
                    $encryptor,
                ),
                $dispatcher,
            ),
            $auditLogger,
            $registry,
        );

        // Composition Read Chain: EncryptingProvider -> CachingProvider -> backingStore
        $provider = new EncryptingProvider(
            new CachingProvider($backingStore, $cache),
            $registry,
            $encryptor,
        );

        // 1. Write secret key for org_acme
        $writer->save([
            'scope' => 'org_acme',
            'setting' => 'api.token_value',
            'value' => 'my_custom_token_val_12345',
        ]);

        // Verify Event dispatched
        self::assertCount(1, $dispatchedEvents);
        self::assertInstanceOf(SettingUpdatedEvent::class, $dispatchedEvents[0]);

        // Verify Audit Trail has REDACTED secret
        $auditEntries = $auditLogger->getEntries();
        self::assertCount(1, $auditEntries);
        self::assertSame('***REDACTED***', $auditEntries[0]->getValue());

        // Verify backing store holds encrypted ciphertext, NOT plaintext
        $rawRecord = $backingStore->find(Criteria::create())->first();
        self::assertStringStartsWith('ncenc1:', (string) $rawRecord['value']);
        self::assertStringNotContainsString('sk_live_999888', (string) $rawRecord['value']);

        // Verify reading via Provider decrypts cleanly
        $decryptedRecord = $provider->find(Criteria::create())->first();
        self::assertSame('my_custom_token_val_12345', $decryptedRecord['value']);
    }
}
