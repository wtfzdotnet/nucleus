<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Rule;

use Wtfzdotnet\Nucleus\Collection\Rules;

final class RuleSet
{
    private Rules $rules;

    /** @var mixed */
    private $default;

    /** @param mixed $default */
    public function __construct(Rules $rules, $default = null)
    {
        $this->rules = $rules;
        $this->default = $default;
    }

    public function getRules(): Rules
    {
        return $this->rules;
    }

    /** @return mixed */
    public function getDefault()
    {
        return $this->default;
    }
}
