<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Provider;

interface BatchWriter extends Writer
{
    /**
     * @param array<int, array<string, mixed>> $records
     */
    public function saveMultiple(array $records): void;
}
