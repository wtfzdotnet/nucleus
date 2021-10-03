<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Service;

use Wtfzdotnet\Nucleus\Collection\Options;
use Wtfzdotnet\Nucleus\Collection\Scopes;
use Wtfzdotnet\Nucleus\Context\Context;
use Wtfzdotnet\Nucleus\Provider\Provider;
use Wtfzdotnet\Nucleus\Setting\Setting;

class ConfigurationService
{
    protected Provider $provider;
    protected Scopes $scopes;
    protected Options $options;

    public function __construct(
        Provider $provider,
        Scopes $scopes,
        ?Options $options = null
    ) {
        $this->provider = $provider;
        $this->scopes   = $scopes;
        $this->options  = $options ?? new Options();
    }

    public function get(string $identifier, ?Context $context = null): ?Setting
    {
    }
}
