<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Option;

final class Option
{
    /** @var mixed */
    private $value;
    private string $label;

    /** @param mixed $value */
    public function __construct($value, string $label)
    {
        $this->value = $value;
        $this->label = $label;
    }

    /** @return mixed */
    public function getValue()
    {
        return $this->value;
    }

    public function getLabel(): string
    {
        return $this->label;
    }
}
