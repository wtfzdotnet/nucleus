<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Exception\Encryption;

use LogicException;

use function sprintf;

class DecryptionFailed extends LogicException
{
    public static function authenticationFailed(string $keyId): self
    {
        return new self(sprintf('Decryption failed for key ID <%s>: authentication MAC or context mismatch.', $keyId));
    }

    public static function malformedEnvelope(string $reason): self
    {
        return new self(sprintf('Malformed encrypted envelope: %s.', $reason));
    }
}
