<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Exception\Service;

use LogicException;

use function sprintf;

class SettingNotRegistered extends LogicException
{
    public static function forIdentifier(string $identifier): self
    {
        return new self(sprintf('No setting is registered for identifier <%s>.', $identifier));
    }
}
