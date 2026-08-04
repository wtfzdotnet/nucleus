<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Intl\Currency;

use Symfony\Component\Intl\Currencies;
use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Collection\Options;
use Wtfzdotnet\Nucleus\Context\LocaleContext;
use Wtfzdotnet\Nucleus\Option\Option;
use Wtfzdotnet\Nucleus\Option\OptionProvider;

final class CurrencyOptionProvider implements OptionProvider
{
    public function getOptions(?Contexts $contexts = null): Options
    {
        $locale = $this->resolveLocale($contexts);

        $options = [];
        foreach (Currencies::getNames($locale) as $code => $name) {
            $options[] = new Option($code, $name);
        }

        return new Options($options);
    }

    private function resolveLocale(?Contexts $contexts): string
    {
        if ($contexts !== null && $contexts->hasContextByClassName(LocaleContext::class)) {
            /** @var LocaleContext $localeContext */
            $localeContext = $contexts->findContextByClassName(LocaleContext::class)->first();

            return $localeContext->getLocale();
        }

        return 'en';
    }
}
