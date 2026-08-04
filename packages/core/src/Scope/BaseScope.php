<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Scope;

use Wtfzdotnet\Nucleus\Collection\Options;

abstract class BaseScope implements Scope
{
    protected string $identifier;
    protected string $label;
    protected ?Scope $parentScope = null;
    protected Options $options;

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

    public function getOptions(): Options
    {
        return $this->options;
    }

    /** @return Scope[] */
    public function getAncestryChain(): array
    {
        $chain = [$this];
        $current = $this->parentScope;

        while ($current !== null) {
            $chain[] = $current;
            $current = $current->getParentScope();
        }

        return $chain;
    }
}
