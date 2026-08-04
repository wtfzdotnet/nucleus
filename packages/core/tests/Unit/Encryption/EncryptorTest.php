<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Encryption;

use function base64_decode;
use function base64_encode;
use function chr;
use function json_decode;
use function json_encode;
use function ord;

use PHPUnit\Framework\TestCase;

use function random_bytes;

use const SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES;

use function strlen;
use function substr;

use Wtfzdotnet\Nucleus\Encryption\ArrayKeyProvider;
use Wtfzdotnet\Nucleus\Encryption\Encryptor;
use Wtfzdotnet\Nucleus\Encryption\Key;
use Wtfzdotnet\Nucleus\Exception\Encryption\DecryptionFailed;

/**
 * @internal
 *
 * @coversNothing
 */
final class EncryptorTest extends TestCase
{
    private Key $keyA;
    private Key $keyB;
    private Encryptor $encryptorA;

    protected function setUp(): void
    {
        $this->keyA = new Key('key-a', random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES));
        $this->keyB = new Key('key-b', random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES));

        $providerA = new ArrayKeyProvider([$this->keyA], 'key-a');
        $this->encryptorA = new Encryptor($providerA);
    }

    /**
     * @dataProvider provideRoundTripCases
     *
     * @param mixed $value
     */
    public function testRoundTrip($value): void
    {
        $context = 'default:payment_gateway_secret';
        $encrypted = $this->encryptorA->encrypt($value, $context);

        self::assertStringStartsWith(Encryptor::PREFIX, $encrypted);

        $decrypted = $this->encryptorA->decrypt($encrypted, $context);
        self::assertSame($value, $decrypted);
    }

    /**
     * @return array<string, array{0: mixed}>
     */
    public static function provideRoundTripCases(): iterable
    {
        return [
            'string' => ['super-secret-api-key'],
            'int' => [42],
            'bool' => [true],
            'float' => [3.14159],
            'array' => [['username' => 'admin', 'pass' => 'p@ss']],
            'null' => [null],
        ];
    }

    public function testKeyRotation(): void
    {
        $context = 'website:api_token';
        $envelope = $this->encryptorA->encrypt('old-secret-data', $context);

        // Construct key provider with current key set to keyB, but keyA still registered for historical reads
        $rotationKeyProvider = new ArrayKeyProvider([$this->keyA, $this->keyB], 'key-b');
        $rotationEncryptor = new Encryptor($rotationKeyProvider);

        // Old envelope decrypts successfully
        self::assertSame('old-secret-data', $rotationEncryptor->decrypt($envelope, $context));

        // New encryptions use keyB
        $newEnvelope = $rotationEncryptor->encrypt('new-secret-data', $context);

        $payloadEncoded = substr($newEnvelope, strlen(Encryptor::PREFIX));
        $decoded = json_decode((string) base64_decode($payloadEncoded, true), true);
        self::assertSame('key-b', $decoded['kid']);
    }

    public function testTamperedCiphertextThrowsDecryptionFailed(): void
    {
        $context = 'default:api_key';
        $envelope = $this->encryptorA->encrypt('secret-value', $context);

        // Tamper with ciphertext by corrupting a character in base64 envelope
        $payloadEncoded = substr($envelope, strlen(Encryptor::PREFIX));
        $decoded = json_decode((string) base64_decode($payloadEncoded, true), true);
        $ct = base64_decode((string) $decoded['ct'], true);
        $ct[0] = chr(ord($ct[0]) ^ 0xFF);
        $decoded['ct'] = base64_encode($ct);

        $tamperedEnvelope = Encryptor::PREFIX . base64_encode((string) json_encode($decoded));

        $this->expectException(DecryptionFailed::class);
        $this->encryptorA->decrypt($tamperedEnvelope, $context);
    }

    public function testMismatchedContextThrowsDecryptionFailed(): void
    {
        $envelope = $this->encryptorA->encrypt('secret-value', 'scopeA:settingX');

        $this->expectException(DecryptionFailed::class);
        // Using a different scope/setting AAD must fail decryption
        $this->encryptorA->decrypt($envelope, 'scopeB:settingX');
    }

    public function testMalformedEnvelopeThrowsDecryptionFailed(): void
    {
        $this->expectException(DecryptionFailed::class);
        $this->encryptorA->decrypt('invalid-prefix-format', 'default:setting');
    }
}
