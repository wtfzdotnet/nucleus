<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Exception\Encryption;

use LogicException;

use function sprintf;

class UnknownKey extends LogicException
{
    public static function forId(string $id): self
    {
        return new self(sprintf('No key registered for key ID <%s>.', $id));
    }
}
