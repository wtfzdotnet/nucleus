<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Exception\Service;

use LogicException;

use function sprintf;

class SettingNotWritable extends LogicException
{
    public static function forIdentifier(string $identifier): self
    {
        return new self(sprintf('Setting <%s> has no Writer configured and cannot be written to.', $identifier));
    }
}
