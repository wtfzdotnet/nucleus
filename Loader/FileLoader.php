<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Loader;

use RuntimeException;
use Symfony\Component\Finder\Finder;

use function array_key_exists;
use function sprintf;

class FileLoader implements Loader
{
    protected Finder $finder;

    /** @var array<string> */
    protected array $paths;

    public function __construct(array $paths = [])
    {
        $this->finder = new Finder();

        foreach ($paths as $path) {
            $this->addPath($path);
        }
    }

    public function addPath(string $path): self
    {
        if (array_key_exists($path, $this->paths)) {
            throw new RuntimeException(sprintf('Path "%s" is already added to the FileLoader', $path));
        }

        $this->paths[] = $path;

        return $this;
    }

    public function retrieveSettings(): array
    {
        // TODO: Implement retrieveSettings() method.
    }

    public function retrieveFeatureFlags(): array
    {
        // TODO: Implement retrieveFeatureFlags() method.
    }
}
