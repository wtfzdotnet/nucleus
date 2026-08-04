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
use Wtfzdotnet\Nucleus\Provider\EncryptingWriter;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class EncryptingWriterTest extends TestCase
{
    private SettingRegistry $registry;
    private Encryptor $encryptor;
    private Key $key;

    protected function setUp(): void
    {
        $this->key = new Key('v1', random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES));
        $this->encryptor = new Encryptor(new ArrayKeyProvider([$this->key], 'v1'));

        $this->registry = new SettingRegistry();

        $sensitiveDef = new SettingDefinition('api_secret', 'API Secret', new StringSetting());
        $sensitiveDef->setSensitive(true);
        $this->registry->add($sensitiveDef);

        $plainDef = new SettingDefinition('theme', 'Theme', new StringSetting());
        $plainDef->setSensitive(false);
        $this->registry->add($plainDef);
    }

    public function testSaveEncryptsSensitiveSetting(): void
    {
        $innerProvider = new ArrayProvider(new Records([]));
        $writer = new EncryptingWriter($innerProvider, $this->registry, $this->encryptor);

        $writer->save(['scope' => 'default', 'setting' => 'api_secret', 'value' => 'raw-secret']);

        $records = $innerProvider->find(Criteria::create());
        self::assertCount(1, $records);
        $storedValue = (string) $records->first()['value'];
        self::assertStringStartsWith(Encryptor::PREFIX, $storedValue);
        self::assertNotEquals('raw-secret', $storedValue);
    }

    public function testSavePassesThroughNonSensitiveSettingWithoutEncrypting(): void
    {
        $innerProvider = new ArrayProvider(new Records([]));
        $writer = new EncryptingWriter($innerProvider, $this->registry, $this->encryptor);

        $writer->save(['scope' => 'default', 'setting' => 'theme', 'value' => 'dark']);

        $records = $innerProvider->find(Criteria::create());
        self::assertCount(1, $records);
        self::assertSame('dark', $records->first()['value']);
    }
}
