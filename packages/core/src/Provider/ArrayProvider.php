<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Provider;

use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Criteria\Criteria;

class ArrayProvider implements Provider, Writer
{
    protected Records $configuration;

    public function __construct(Records $configuration)
    {
        $this->configuration = $configuration;
    }

    public function find(Criteria $criteria): Records
    {
        return $this->configuration->matching($criteria);
    }

    /** @param array<string,mixed> $record */
    public function save(array $record): void
    {
        $this->configuration->add($record);
    }

    public function delete(Criteria $criteria): void
    {
        foreach ($this->configuration->matching($criteria) as $key => $record) {
            $this->configuration->remove($key);
        }
    }
}
