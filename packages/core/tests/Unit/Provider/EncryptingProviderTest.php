<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Provider;

use PHPUnit\Framework\TestCase;

use function random_bytes;

use const SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES;

use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Encryption\ArrayKeyProvider;
use Wtfzdotnet\Nucleus\Encryption\Encryptor;
use Wtfzdotnet\Nucleus\Encryption\Key;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Provider\EncryptingProvider;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class EncryptingProviderTest extends TestCase
{
    private SettingRegistry $registry;
    private Encryptor $encryptor;
    private Key $key;

    protected function setUp(): void
    {
        $this->key = new Key('v1', random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES));
        $this->encryptor = new Encryptor(new ArrayKeyProvider([$this->key], 'v1'));

        $this->registry = new SettingRegistry();

        $sensitiveDef = new SettingDefinition('secret_token', 'Secret Token', new StringSetting());
        $sensitiveDef->setSensitive(true);
        $this->registry->add($sensitiveDef);

        $plainDef = new SettingDefinition('site_title', 'Site Title', new StringSetting());
        $plainDef->setSensitive(false);
        $this->registry->add($plainDef);
    }

    public function testFindDecryptsSensitiveSetting(): void
    {
        $ciphertext = $this->encryptor->encrypt('my-super-secret', 'default:secret_token');

        $innerProvider = new ArrayProvider(new Records([
            ['scope' => 'default', 'setting' => 'secret_token', 'value' => $ciphertext],
        ]));

        $provider = new EncryptingProvider($innerProvider, $this->registry, $this->encryptor);
        $records = $provider->find(Criteria::create());

        self::assertCount(1, $records);
        self::assertSame('my-super-secret', $records->first()['value']);
    }

    public function testFindPassesThroughNonSensitiveSettingWithoutDecrypting(): void
    {
        $innerProvider = new ArrayProvider(new Records([
            ['scope' => 'default', 'setting' => 'site_title', 'value' => 'My Webshop'],
        ]));

        $provider = new EncryptingProvider($innerProvider, $this->registry, $this->encryptor);
        $records = $provider->find(Criteria::create());

        self::assertCount(1, $records);
        self::assertSame('My Webshop', $records->first()['value']);
    }
}
