<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Encryption;

use PHPUnit\Framework\TestCase;

use function random_bytes;

use const SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES;

use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Encryption\ArrayKeyProvider;
use Wtfzdotnet\Nucleus\Encryption\Encryptor;
use Wtfzdotnet\Nucleus\Encryption\Key;
use Wtfzdotnet\Nucleus\Encryption\Reencryptor;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class ReencryptorTest extends TestCase
{
    public function testReencryptsHistoricalCiphertextsToCurrentKey(): void
    {
        $keyA = new Key('key-a', random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES));
        $keyB = new Key('key-b', random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES));

        // Historical encryptor used keyA
        $encryptorA = new Encryptor(new ArrayKeyProvider([$keyA], 'key-a'));
        $envelopeA = $encryptorA->encrypt('super-secret', 'default:db_pass');

        $registry = new SettingRegistry();
        $def = new SettingDefinition('db_pass', 'DB Password', new StringSetting());
        $def->setSensitive(true);
        $registry->add($def);

        $provider = new ArrayProvider(new Records([
            ['scope' => 'default', 'setting' => 'db_pass', 'value' => $envelopeA],
        ]));

        // Current key provider has currentKey = keyB, but keyA registered for reads
        $currentProvider = new ArrayKeyProvider([$keyA, $keyB], 'key-b');
        $encryptorB = new Encryptor($currentProvider);

        $reencryptor = new Reencryptor($registry, $encryptorB);
        $count = $reencryptor->reencrypt($provider, $provider);

        self::assertSame(1, $count);

        // Verify stored value is now encrypted with keyB
        $updatedRecord = $provider->find(Criteria::create())->first();
        self::assertTrue($encryptorB->isEncryptedWithCurrentKey((string) $updatedRecord['value']));
        self::assertSame('super-secret', $encryptorB->decrypt((string) $updatedRecord['value'], 'default:db_pass'));
    }
}
