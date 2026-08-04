<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Exception\Encryption;

use LogicException;

use function sprintf;

class InvalidKey extends LogicException
{
    public static function wrongLength(int $givenLength, int $expectedLength): self
    {
        return new self(sprintf(
            'Secret key must be exactly %d bytes, %d bytes given.',
            $expectedLength,
            $givenLength,
        ));
    }
}
