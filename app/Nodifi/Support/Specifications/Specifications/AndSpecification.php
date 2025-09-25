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
        $messages = collect($this->specification->run());
        $andMessages = collect($this->andSpecification->run());

        if ($messages->filter->isFailure()->isEmpty() && $andMessages->filter->isFailure()->isEmpty()) {
            return [
                ...collect($messages)
                    ->filter->isNotFailure()
                    ->values(),
                ...collect($andMessages)
                    ->filter->isNotFailure()
                    ->values(),
            ];
        }

        return [
            ...$messages,
            ...$andMessages,
        ];
    }
}
