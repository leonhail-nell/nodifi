<?php

declare(strict_types=1);

namespace App\Nodifi\Support\Specifications\Specifications;

use App\Nodifi\Support\Specifications\Contracts;
use App\Nodifi\Support\Specifications\Specification;

final class AndSpecification extends Specification
{
    public function __construct(
        private Contracts\Specification $specification,
        private Contracts\Specification $andSpecification,
    ) {}

    public function run(): array
    {
        if ($this->specification->passes() && $this->andSpecification->passes()) {
            return [
                ...collect($this->specification->run())
                    ->filter->isNotFailure()
                    ->values(),
                ...collect($this->andSpecification->run())
                    ->filter->isNotFailure()
                    ->values(),
            ];
        }

        return [
            ...$this->specification->run(),
            ...$this->andSpecification->run(),
        ];
    }
}
