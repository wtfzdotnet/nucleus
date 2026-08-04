<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Definition;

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
        $stack = [];

        foreach ($registry->all() as $definition) {
            $id = $definition->getIdentifier();
            if (!isset($visited[$id])) {
                $cycle = $this->dfs($id, $registry, $visited, $stack, []);
                if ($cycle !== null) {
                    return $cycle;
                }
            }
        }

        return null;
    }

    /**
     * @param array<string, bool> $visited
     * @param array<string, bool> $stack
     * @param string[] $path
     *
     * @return null|string[]
     */
    private function dfs(string $currentId, SettingRegistry $registry, array &$visited, array &$stack, array $path): ?array
    {
        $visited[$currentId] = true;
        $stack[$currentId] = true;
        $path[] = $currentId;

        $def = $registry->get($currentId);
        if ($def !== null) {
            foreach ($def->getDepends() as $dependency) {
                $depId = $dependency->getSettingIdentifier();

                if (!isset($visited[$depId])) {
                    $cycle = $this->dfs($depId, $registry, $visited, $stack, $path);

                    if ($cycle !== null) {
                        return $cycle;
                    }
                } elseif (isset($stack[$depId]) && $stack[$depId]) {
                    $path[] = $depId;

                    return $path;
                }
            }
        }

        $stack[$currentId] = false;

        return null;
    }
}
