<?php

declare(strict_types=1);

namespace App\Nodifi\Support\Specifications\Concerns;

trait FailsIfErrorsArePresent
{
    /**
     * @return \App\Nodifi\Support\Specifications\Data\SpecificationMessage[]
     */
    abstract public function run(): array;

    public function passes(): bool
    {
        return collect($this->run())
            ->filter->isFailure()
            ->isEmpty();
    }
}
