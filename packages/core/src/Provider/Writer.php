<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Provider;

use Wtfzdotnet\Nucleus\Criteria\Criteria;

/**
 * A sibling port to Provider, kept as a separate interface (not a shared parent)
 * so an adapter that is legitimately read-only never has to fake a write implementation.
 */
interface Writer
{
    /**
     * Persists a single record. Insert-vs-update / upsert semantics are adapter-defined;
     * this port only guarantees the record is durably stored.
     *
     * @param array<string,mixed> $record e.g. ['scope' => ..., 'setting' => ..., 'value' => ...]
     */
    public function save(array $record): void;

    /**
     * Removes every record matching the given criteria - mirrors Provider::find()'s Criteria contract.
     */
    public function delete(Criteria $criteria): void;
}
