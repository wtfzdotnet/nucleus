<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Definition;

use Doctrine\Common\Collections\Expr\Expression;

/**
 * Declares that a setting is only relevant (e.g. shown/required in a form) when the
 * referenced setting's resolved value satisfies the given condition. Purely declarative
 * metadata for a UI/form-rendering layer - not enforced by resolution itself.
 */
final class Dependency
{
    private string $settingIdentifier;
    private Expression $condition;

    public function __construct(string $settingIdentifier, Expression $condition)
    {
        $this->settingIdentifier = $settingIdentifier;
        $this->condition = $condition;
    }

    public function getSettingIdentifier(): string
    {
        return $this->settingIdentifier;
    }

    public function getCondition(): Expression
    {
        return $this->condition;
    }
}
