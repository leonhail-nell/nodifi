<?php

declare(strict_types=1);

namespace App\Nodifi\Support\Specifications\Contracts;

use App\Nodifi\Support\Specifications\Data\SpecificationMessage;

interface Specification
{
    /**
     * @param  Specification|iterable<Specification>|null  $validation
     */
    public function and(self|iterable|null $validation): self;

    /**
     * @param  Specification|iterable<Specification>|null  $validation
     */
    public function or(self|iterable|null $validation): self;

    /**
     * @param  Specification|iterable<Specification>|callable(Specification): Specification|null  $validation
     */
    public function if(bool $value, self|iterable|callable|null $validation): self;

    /**
     * @param  Specification|iterable<Specification>|callable(Specification): Specification|null  $validation
     */
    public function unless(bool $value, self|iterable|callable|null $validation): self;

    /**
     * @return SpecificationMessage[]
     */
    public function run(): array;
}
