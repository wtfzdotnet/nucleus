<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Encryption;

use function base64_decode;
use function base64_encode;
use function is_array;
use function json_decode;
use function json_encode;
use function random_bytes;
use function serialize;
use function sodium_crypto_aead_xchacha20poly1305_ietf_decrypt;
use function sodium_crypto_aead_xchacha20poly1305_ietf_encrypt;

use const SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES;

use SodiumException;

use function strlen;
use function strpos;
use function substr;
use function unserialize;

use Wtfzdotnet\Nucleus\Exception\Encryption\DecryptionFailed;

final class Encryptor
{
    public const PREFIX = 'ncenc1:';

    private KeyProvider $keyProvider;

    public function __construct(KeyProvider $keyProvider)
    {
        $this->keyProvider = $keyProvider;
    }

    /**
     * @param mixed $plaintext
     */
    public function encrypt($plaintext, string $context): string
    {
        $key = $this->keyProvider->getCurrentKey();
        $serialized = serialize($plaintext);
        $nonce = random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);

        $ciphertext = sodium_crypto_aead_xchacha20poly1305_ietf_encrypt(
            $serialized,
            $context,
            $nonce,
            $key->getSecret(),
        );

        $payload = [
            'v' => 1,
            'kid' => $key->getId(),
            'n' => base64_encode($nonce),
            'ct' => base64_encode($ciphertext),
        ];

        return self::PREFIX . base64_encode((string) json_encode($payload));
    }

    /**
     * @return mixed
     */
    public function decrypt(string $envelope, string $context)
    {
        if (strpos($envelope, self::PREFIX) !== 0) {
            throw DecryptionFailed::malformedEnvelope('Missing ncenc1: prefix');
        }

        $payloadEncoded = substr($envelope, strlen(self::PREFIX));
        $rawJson = base64_decode($payloadEncoded, true);

        if ($rawJson === false) {
            throw DecryptionFailed::malformedEnvelope('Invalid base64 envelope payload');
        }

        $decoded = json_decode($rawJson, true);

        if (
            !is_array($decoded)
            || !isset($decoded['v'], $decoded['kid'], $decoded['n'], $decoded['ct'])
        ) {
            throw DecryptionFailed::malformedEnvelope('Invalid envelope JSON structure');
        }

        $keyId = (string) $decoded['kid'];
        $key = $this->keyProvider->getKey($keyId);

        $nonce = base64_decode((string) $decoded['n'], true);
        $ciphertext = base64_decode((string) $decoded['ct'], true);

        if (
            $nonce === false
            || $ciphertext === false
            || strlen($nonce) !== SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES
        ) {
            throw DecryptionFailed::malformedEnvelope('Invalid nonce or ciphertext decoding');
        }

        try {
            $decrypted = sodium_crypto_aead_xchacha20poly1305_ietf_decrypt(
                $ciphertext,
                $context,
                $nonce,
                $key->getSecret(),
            );
        } catch (SodiumException $e) {
            throw DecryptionFailed::authenticationFailed($keyId);
        }

        if ($decrypted === false) {
            throw DecryptionFailed::authenticationFailed($keyId);
        }

        // Native unserialize is safe here because the ciphertext has passed sodium AEAD authentication prior to this step.
        return unserialize($decrypted);
    }

    public function isEncryptedWithCurrentKey(string $envelope): bool
    {
        if (strpos($envelope, self::PREFIX) !== 0) {
            return false;
        }

        $payloadEncoded = substr($envelope, strlen(self::PREFIX));
        $rawJson = base64_decode($payloadEncoded, true);

        if ($rawJson === false) {
            return false;
        }

        $decoded = json_decode($rawJson, true);

        if (!is_array($decoded) || !isset($decoded['kid'])) {
            return false;
        }

        return $decoded['kid'] === $this->keyProvider->getCurrentKey()->getId();
    }

    public function reencrypt(string $envelope, string $context): string
    {
        $plaintext = $this->decrypt($envelope, $context);

        return $this->encrypt($plaintext, $context);
    }
}
