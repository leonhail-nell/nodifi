<?php

declare(strict_types=1);

namespace App\Nodifi\Support\Specifications;

use App\Nodifi\Support\Specifications\Concerns\LogicalConjunction;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;

abstract class Specification implements Contracts\Specification
{
    use LogicalConjunction;

    /**
     * @return SpecificationMessage[]
     */
    abstract public function run(): array;
}
