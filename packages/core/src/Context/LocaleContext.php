<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Context;

final class LocaleContext implements Context
{
    private string $locale;

    public function __construct(string $locale)
    {
        $this->locale = $locale;
    }

    public function getLocale(): string
    {
        return $this->locale;
    }
}
