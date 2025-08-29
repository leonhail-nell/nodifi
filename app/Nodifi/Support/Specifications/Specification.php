<?php

declare(strict_types=1);

namespace App\Nodifi\Support\Specifications;

use App\Nodifi\Support\Specifications\Concerns\FailsIfErrorsArePresent;
use App\Nodifi\Support\Specifications\Concerns\LogicalConjunction;

abstract class Specification implements Contracts\Specification
{
    use FailsIfErrorsArePresent;
    use LogicalConjunction;

    /**
     * @return \App\Nodifi\Support\Specifications\Data\SpecificationMessage[]
     */
    abstract public function run(): array;
}
