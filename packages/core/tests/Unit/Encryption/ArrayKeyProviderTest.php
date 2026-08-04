<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Encryption;

use PHPUnit\Framework\TestCase;

use function random_bytes;

use const SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES;

use Wtfzdotnet\Nucleus\Encryption\ArrayKeyProvider;
use Wtfzdotnet\Nucleus\Encryption\Key;
use Wtfzdotnet\Nucleus\Exception\Encryption\UnknownKey;

/**
 * @internal
 *
 * @coversNothing
 */
final class ArrayKeyProviderTest extends TestCase
{
    public function testGetAndGetCurrentKey(): void
    {
        $key1 = new Key('v1', random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES));
        $key2 = new Key('v2', random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES));

        $provider = new ArrayKeyProvider([$key1, $key2], 'v2');

        self::assertSame($key2, $provider->getCurrentKey());
        self::assertSame($key1, $provider->getKey('v1'));
        self::assertSame($key2, $provider->getKey('v2'));
    }

    public function testUnknownKeyThrows(): void
    {
        $key1 = new Key('v1', random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES));
        $provider = new ArrayKeyProvider([$key1], 'v1');

        $this->expectException(UnknownKey::class);
        $provider->getKey('v99');
    }

    public function testUnknownCurrentKeyThrows(): void
    {
        $key1 = new Key('v1', random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES));

        $this->expectException(UnknownKey::class);
        new ArrayKeyProvider([$key1], 'v2');
    }
}
