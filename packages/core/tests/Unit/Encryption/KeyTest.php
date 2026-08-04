<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Encryption;

use PHPUnit\Framework\TestCase;

use function random_bytes;

use const SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES;

use Wtfzdotnet\Nucleus\Encryption\Key;
use Wtfzdotnet\Nucleus\Exception\Encryption\InvalidKey;

/**
 * @internal
 *
 * @coversNothing
 */
final class KeyTest extends TestCase
{
    public function testValidKeyLength(): void
    {
        $secret = random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES);
        $key = new Key('key-1', $secret);

        self::assertSame('key-1', $key->getId());
        self::assertSame($secret, $key->getSecret());
    }

    public function testInvalidKeyLengthThrows(): void
    {
        $this->expectException(InvalidKey::class);
        new Key('key-1', 'too-short');
    }
}
