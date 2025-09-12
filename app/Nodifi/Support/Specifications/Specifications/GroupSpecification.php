<?php

declare(strict_types=1);

namespace App\Nodifi\Support\Specifications\Specifications;

use App\Nodifi\Support\Specifications\Contracts;
use App\Nodifi\Support\Specifications\Specification;

final class GroupSpecification extends Specification
{
    private bool $passes = true;

    public function __construct() {}

    public function run(): array
    {
        return [];
    }

    public function passes(): bool
    {
        return $this->passes;
    }

    public function or(Contracts\Specification|iterable|callable|null $validation): Contracts\Specification
    {
        $this->passes = false;

        return parent::or($validation);
    }

    public function and(Contracts\Specification|iterable|callable|null $validation): Contracts\Specification
    {
        $this->passes = true;

        return parent::and($validation);
    }
}
