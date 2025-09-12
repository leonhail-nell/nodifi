<?php

declare(strict_types=1);

namespace App\Nodifi\Support\Specifications\Contracts;

interface Specification
{
    /**
     * @param  \App\Nodifi\Support\Specifications\Contracts\Specification|iterable<\App\Nodifi\Support\Specifications\Contracts\Specification>|callable(\App\Nodifi\Support\Specifications\Contracts\Specification): \App\Nodifi\Support\Specifications\Contracts\Specification|null  $validation
     */
    public function and(self|iterable|callable|null $validation): self;

    /**
     * @param  \App\Nodifi\Support\Specifications\Contracts\Specification|iterable<\App\Nodifi\Support\Specifications\Contracts\Specification>|callable(\App\Nodifi\Support\Specifications\Contracts\Specification): \App\Nodifi\Support\Specifications\Contracts\Specification|null  $validation
     */
    public function or(self|iterable|callable|null $validation): self;

    /**
     * @param  \App\Nodifi\Support\Specifications\Contracts\Specification|iterable<\App\Nodifi\Support\Specifications\Contracts\Specification>|callable(\App\Nodifi\Support\Specifications\Contracts\Specification): \App\Nodifi\Support\Specifications\Contracts\Specification|null  $validation
     */
    public function if(bool $value, self|iterable|callable|null $validation): self;

    /**
     * @param  \App\Nodifi\Support\Specifications\Contracts\Specification|iterable<\App\Nodifi\Support\Specifications\Contracts\Specification>|callable(\App\Nodifi\Support\Specifications\Contracts\Specification): \App\Nodifi\Support\Specifications\Contracts\Specification|null  $validation
     */
    public function unless(bool $value, self|iterable|callable|null $validation): self;

    public function passes(): bool;

    /**
     * @return \App\Nodifi\Support\Specifications\Data\SpecificationMessage[]
     */
    public function run(): array;
}
