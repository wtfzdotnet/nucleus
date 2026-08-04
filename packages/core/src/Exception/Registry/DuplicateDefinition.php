<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Exception\Registry;

use LogicException;

use function sprintf;

class DuplicateDefinition extends LogicException
{
    public static function forIdentifier(string $identifier): self
    {
        return new self(sprintf('A definition for identifier <%s> is already registered.', $identifier));
    }
}
