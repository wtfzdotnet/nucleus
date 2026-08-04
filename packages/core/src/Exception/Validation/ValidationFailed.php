<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Exception\Validation;

use InvalidArgumentException;

use function sprintf;

class ValidationFailed extends InvalidArgumentException
{
    public static function forSetting(string $settingId, string $message): self
    {
        return new self(sprintf('Validation failed for setting <%s>: %s', $settingId, $message));
    }
}
