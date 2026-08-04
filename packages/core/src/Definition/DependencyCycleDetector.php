<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Definition;

use function array_reverse;

use SplStack;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;

final class DependencyCycleDetector
{
    /**
     * Checks if the setting registry contains any circular dependency loops.
     *
     * @return null|string[] returns list of setting IDs in the cycle if found, or null if clean
     */
    public function detectCycle(SettingRegistry $registry): ?array
    {
        $visited = [];
        $stack = new SplStack();

        foreach ($registry->all() as $definition) {
            $id = $definition->getIdentifier();
            if (!isset($visited[$id])) {
                $cycle = $this->dfs($id, $registry, $visited, $stack);
                if ($cycle !== null) {
                    return $cycle;
                }
            }
        }

        return null;
    }

    /**
     * @param array<string, bool> $visited
     *
     * @return null|string[]
     */
    private function dfs(string $currentId, SettingRegistry $registry, array &$visited, SplStack $stack): ?array
    {
        $visited[$currentId] = true;
        $stack->push($currentId);

        $def = $registry->get($currentId);
        if ($def !== null) {
            foreach ($def->getDepends() as $dependency) {
                $depId = $dependency->getSettingIdentifier();

                if (!isset($visited[$depId])) {
                    $cycle = $this->dfs($depId, $registry, $visited, $stack);
                    if ($cycle !== null) {
                        return $cycle;
                    }
                } else {
                    $path = [];
                    $found = false;
                    foreach ($stack as $item) {
                        $path[] = (string) $item;
                        if ($item === $depId) {
                            $found = true;

                            break;
                        }
                    }

                    if ($found) {
                        $path[] = $depId;

                        return array_reverse($path);
                    }
                }
            }
        }

        $stack->pop();

        return null;
    }
}
