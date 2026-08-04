<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Event;

use Wtfzdotnet\Nucleus\Criteria\Criteria;

final class SettingDeletedEvent
{
    private Criteria $criteria;

    public function __construct(Criteria $criteria)
    {
        $this->criteria = $criteria;
    }

    public function getCriteria(): Criteria
    {
        return $this->criteria;
    }
}
