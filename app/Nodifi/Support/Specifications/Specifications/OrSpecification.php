<?php

declare(strict_types=1);

namespace App\Nodifi\Support\Specifications\Specifications;

use App\Nodifi\Support\Specifications\Contracts;
use App\Nodifi\Support\Specifications\Specification;

final class OrSpecification extends Specification
{
    public function __construct(
        private Contracts\Specification $specification,
        private Contracts\Specification $orSpecification,
    ) {}

    public function run(): array
    {
        $specificationPasses = $this->specification->passes();
        $orSpecificationPasses = $this->orSpecification->passes();

        if ($specificationPasses || $orSpecificationPasses) {
            return [
                ...($specificationPasses ? collect($this->specification->run())
                    ->filter->isNotFailure()
                    ->values() : []),
                ...($orSpecificationPasses ? collect($this->orSpecification->run())
                    ->filter->isNotFailure()
                    ->values() : []),
            ];
        }

        return [...$this->specification->run(), ...$this->orSpecification->run()];
    }
}
