<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Setting;

use Wtfzdotnet\Nucleus\Scope\Scope;

abstract class BaseSetting implements Setting
{
    protected string $identifier;
    protected string $label;
    protected ?Scope $parentScope;

    public function getIdentifier(): string
    {
        return $this->identifier;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getParentScope(): ?Scope
    {
        return $this->parentScope;
    }
}
