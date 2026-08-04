<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Collection;

use Doctrine\Common\Collections\ArrayCollection;

use function get_class;

use Wtfzdotnet\Nucleus\Context\Context;

/**
 * @extends ArrayCollection<int,Context>
 */
class Contexts extends ArrayCollection
{
    public function findContext(Context $targetContext): self
    {
        return $this->filter(static function (Context $context) use ($targetContext) {
            return $context instanceof $targetContext;
        });
    }

    public function findContextByClassName(string $targetContext): self
    {
        return $this->filter(static function (Context $context) use ($targetContext) {
            return get_class($context) === $targetContext;
        });
    }

    public function hasContext(Context $targetContext): bool
    {
        return $this->findContext($targetContext)->count() > 0;
    }

    public function hasContextByClassName(string $targetContextClassName): bool
    {
        return $this->findContextByClassName($targetContextClassName)->count() > 0;
    }
}
