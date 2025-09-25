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
        $messages = collect($this->specification->run());
        $orMessages = collect($this->orSpecification->run());

        $specificationPasses = $messages->filter->isFailure()->isEmpty();
        $orSpecificationPasses = $orMessages->filter->isFailure()->isEmpty();

        if ($specificationPasses || $orSpecificationPasses) {
            return [
                ...($specificationPasses ? collect($messages)
                    ->filter->isNotFailure()
                    ->values() : []),
                ...($orSpecificationPasses ? collect($orMessages)
                    ->filter->isNotFailure()
                    ->values() : []),
            ];
        }

        return [...$messages, ...$orMessages];
    }
}
