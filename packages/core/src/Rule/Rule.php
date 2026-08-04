<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Rule;

use Doctrine\Common\Collections\Expr\Expression;

final class Rule
{
    private Expression $condition;

    /** @var mixed */
    private $value;

    /** @param mixed $value */
    public function __construct(Expression $condition, $value)
    {
        $this->condition = $condition;
        $this->value = $value;
    }

    public function getCondition(): Expression
    {
        return $this->condition;
    }

    /** @return mixed */
    public function getValue()
    {
        return $this->value;
    }
}
