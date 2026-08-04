<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Validation;

use function sprintf;

final class RangeValidator implements ValidatorInterface
{
    private ?float $min;
    private ?float $max;

    public function __construct(?float $min = null, ?float $max = null)
    {
        $this->min = $min;
        $this->max = $max;
    }

    public function validate($value): bool
    {
        if ($this->min !== null && $value < $this->min) {
            return false;
        }

        if ($this->max !== null && $value > $this->max) {
            return false;
        }

        return true;
    }

    public function getErrorMessage(string $settingId): string
    {
        return sprintf('Value must be within range [%s, %s].', $this->min !== null ? (string) $this->min : '-∞', $this->max !== null ? (string) $this->max : '∞');
    }
}
