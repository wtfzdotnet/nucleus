<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Scope;

use Wtfzdotnet\Nucleus\Collection\Options;

use function sprintf;

abstract class NamedScope extends BaseScope
{
    public function __construct(
        string $identifier,
        string $label,
        ?Scope $parentScope = null,
        ?Options $options = null
    ) {
        $this->identifier  = $identifier;
        $this->label       = $label;
        $this->parentScope = $parentScope;
        $this->options     = $options ?? new Options();
    }

    public function getTranslationKey(): string
    {
        return sprintf('nucleus.scope.%s', $this->identifier);
    }
}
