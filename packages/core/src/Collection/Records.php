<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Collection;

use Doctrine\Common\Collections\ArrayCollection;

/**
 * A domain-neutral collection of scoped records (e.g. `['scope' => ..., 'setting' => ..., 'value' => ...]`),
 * as read from / written to a Provider. Not specific to "settings" - the same shape backs feature flags,
 * user profile preferences, or any other scoped key/value data a Provider adapter chooses to store this way.
 *
 * @template TKey of array-key
 * @template T
 *
 * @extends ArrayCollection<TKey,T>
 */
class Records extends ArrayCollection
{
    /**
     * Creates a new instance from the specified elements.
     *
     * This method is provided for derived classes to specify how a new
     * instance should be created when constructor semantics have changed.
     *
     * @param array $elements elements
     *
     * @psalm-param array<TKey,T> $elements
     *
     * @return static
     *
     * @psalm-return static<TKey,T>
     */
    protected function createFrom(array $elements)
    {
        return new static($elements);
    }
}
