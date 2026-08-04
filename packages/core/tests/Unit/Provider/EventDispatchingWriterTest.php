<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Provider;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Event\EventDispatcherInterface;
use Wtfzdotnet\Nucleus\Event\SettingDeletedEvent;
use Wtfzdotnet\Nucleus\Event\SettingUpdatedEvent;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Provider\EventDispatchingWriter;

/**
 * @internal
 *
 * @coversNothing
 */
final class EventDispatchingWriterTest extends TestCase
{
    public function testSaveDispatchesSettingUpdatedEvent(): void
    {
        $inner = new ArrayProvider(new Records([]));

        $dispatchedEvents = [];
        $dispatcher = new class($dispatchedEvents) implements EventDispatcherInterface {
            private array $events;

            public function __construct(array &$events)
            {
                $this->events = &$events;
            }

            public function dispatch(object $event): object
            {
                $this->events[] = $event;

                return $event;
            }
        };

        $writer = new EventDispatchingWriter($inner, $dispatcher);
        $writer->save(['scope' => 'default', 'setting' => 'theme', 'value' => 'dark']);

        self::assertCount(1, $dispatchedEvents);
        self::assertInstanceOf(SettingUpdatedEvent::class, $dispatchedEvents[0]);
        self::assertSame('default', $dispatchedEvents[0]->getScope());
        self::assertSame('theme', $dispatchedEvents[0]->getSetting());
        self::assertSame('dark', $dispatchedEvents[0]->getValue());
    }

    public function testDeleteDispatchesSettingDeletedEvent(): void
    {
        $inner = new ArrayProvider(new Records([]));

        $dispatchedEvents = [];
        $dispatcher = new class($dispatchedEvents) implements EventDispatcherInterface {
            private array $events;

            public function __construct(array &$events)
            {
                $this->events = &$events;
            }

            public function dispatch(object $event): object
            {
                $this->events[] = $event;

                return $event;
            }
        };

        $writer = new EventDispatchingWriter($inner, $dispatcher);
        $crit = Criteria::create();
        $writer->delete($crit);

        self::assertCount(1, $dispatchedEvents);
        self::assertInstanceOf(SettingDeletedEvent::class, $dispatchedEvents[0]);
        self::assertSame($crit, $dispatchedEvents[0]->getCriteria());
    }
}
