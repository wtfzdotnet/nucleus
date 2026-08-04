<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Encryption;

use const SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES;

use function strlen;

use Wtfzdotnet\Nucleus\Exception\Encryption\InvalidKey;

final class Key
{
    private string $id;
    private string $secret;

    public function __construct(string $id, string $secret)
    {
        if (strlen($secret) !== SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES) {
            throw InvalidKey::wrongLength(strlen($secret), SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES);
        }

        $this->id = $id;
        $this->secret = $secret;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getSecret(): string
    {
        return $this->secret;
    }
}
