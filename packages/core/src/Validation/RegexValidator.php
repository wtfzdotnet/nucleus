<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Validation;

use function preg_match;
use function sprintf;

final class RegexValidator implements ValidatorInterface
{
    private string $pattern;

    public function __construct(string $pattern)
    {
        $this->pattern = $pattern;
    }

    public function validate($value): bool
    {
        return preg_match($this->pattern, (string) $value) === 1;
    }

    public function getErrorMessage(string $settingId): string
    {
        return sprintf('Value does not match required pattern <%s>.', $this->pattern);
    }
}
