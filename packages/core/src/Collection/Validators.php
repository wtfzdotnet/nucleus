<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Collection;

use Doctrine\Common\Collections\ArrayCollection;
use Wtfzdotnet\Nucleus\Validation\ValidatorInterface;

/**
 * @extends ArrayCollection<int, ValidatorInterface>
 */
class Validators extends ArrayCollection {}
