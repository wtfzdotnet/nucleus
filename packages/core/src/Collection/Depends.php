<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Collection;

use Doctrine\Common\Collections\ArrayCollection;
use Wtfzdotnet\Nucleus\Definition\Dependency;

/**
 * @extends ArrayCollection<int,Dependency>
 */
class Depends extends ArrayCollection {}
