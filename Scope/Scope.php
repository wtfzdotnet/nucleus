<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Scope;

use Wtfzdotnet\Nucleus\Collection\Options;

interface Scope
{
    public function getIdentifier(): string;

    public function getLabel(): string;

    public function getParentScope(): ?Scope;

    public function getOptions(): Options;

    public function getTranslationKey(): string;
}
