<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Provider;

use function array_values;

use PHPUnit\Framework\TestCase;

use function random_bytes;

use const SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES;

use function strpos;

use Wtfzdotnet\Nucleus\Cache\ArrayCache;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Encryption\ArrayKeyProvider;
use Wtfzdotnet\Nucleus\Encryption\Encryptor;
use Wtfzdotnet\Nucleus\Encryption\Key;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Provider\CachingProvider;
use Wtfzdotnet\Nucleus\Provider\EncryptingProvider;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class EncryptingCachingCompositionTest extends TestCase
{
    public function testCompositionEnsuresCacheStoresOnlyCiphertextAndCallerReceivesPlaintext(): void
    {
        $key = new Key('k1', random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES));
        $encryptor = new Encryptor(new ArrayKeyProvider([$key], 'k1'));

        $registry = new SettingRegistry();
        $settingDef = new SettingDefinition('db_password', 'DB Password', new StringSetting());
        $settingDef->setSensitive(true);
        $registry->add($settingDef);

        $plaintext = 'SecretP@ssword123!';
        $encryptedVal = $encryptor->encrypt($plaintext, 'default:db_password');

        $backingStore = new ArrayProvider(new Records([
            ['scope' => 'default', 'setting' => 'db_password', 'value' => $encryptedVal],
        ]));

        $cache = new ArrayCache();
        // Correct composition: CachingProvider wraps raw backing store, EncryptingProvider wraps CachingProvider
        $cachingProvider = new CachingProvider($backingStore, $cache, 60);
        $encryptingProvider = new EncryptingProvider($cachingProvider, $registry, $encryptor);

        $criteria = Criteria::create();
        $criteria->andWhere(Criteria::expr()->eq('setting', 'db_password'));

        // First find: populates cache from backing store
        $records1 = $encryptingProvider->find($criteria);
        self::assertCount(1, $records1);
        self::assertSame($plaintext, $records1->first()['value']);

        // Inspect raw cache contents
        $cachedEntries = array_values($cache->all());
        self::assertCount(1, $cachedEntries);
        $cachedRecordArray = $cachedEntries[0];
        $cachedStoredValue = (string) $cachedRecordArray[0]['value'];

        // Assert cached payload is encrypted envelope and does NOT contain plaintext
        self::assertStringStartsWith(Encryptor::PREFIX, $cachedStoredValue);
        self::assertFalse(strpos($cachedStoredValue, $plaintext));

        // Second find: served from cache, still successfully decrypts plaintext for caller
        $records2 = $encryptingProvider->find($criteria);
        self::assertCount(1, $records2);
        self::assertSame($plaintext, $records2->first()['value']);
    }
}
