<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Event;

interface EventDispatcherInterface
{
    public function dispatch(object $event): object;
}
