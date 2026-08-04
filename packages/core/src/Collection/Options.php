<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Collection;

use Doctrine\Common\Collections\ArrayCollection;
use Wtfzdotnet\Nucleus\Option\Option;

/**
 * Holds Option instances, as returned by an OptionProvider.
 *
 * @extends ArrayCollection<int,Option>
 */
class Options extends ArrayCollection {}
