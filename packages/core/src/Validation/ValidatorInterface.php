<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Validation;

interface ValidatorInterface
{
    /**
     * @param mixed $value
     */
    public function validate($value): bool;

    public function getErrorMessage(string $settingId): string;
}
