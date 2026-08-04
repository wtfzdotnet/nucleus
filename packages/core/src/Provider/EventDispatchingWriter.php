<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Provider;

use Psr\EventDispatcher\EventDispatcherInterface as PsrEventDispatcherInterface;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Event\SettingDeletedEvent;
use Wtfzdotnet\Nucleus\Event\SettingUpdatedEvent;

final class EventDispatchingWriter implements Writer
{
    private Writer $inner;
    private PsrEventDispatcherInterface $dispatcher;

    public function __construct(Writer $inner, PsrEventDispatcherInterface $dispatcher)
    {
        $this->inner = $inner;
        $this->dispatcher = $dispatcher;
    }

    public function save(array $record): void
    {
        $this->inner->save($record);

        if (isset($record['scope'], $record['setting'])) {
            $this->dispatcher->dispatch(new SettingUpdatedEvent(
                (string) $record['scope'],
                (string) $record['setting'],
                $record['value'] ?? null,
            ));
        }
    }

    public function delete(Criteria $criteria): void
    {
        $this->inner->delete($criteria);
        $this->dispatcher->dispatch(new SettingDeletedEvent($criteria));
    }
}
