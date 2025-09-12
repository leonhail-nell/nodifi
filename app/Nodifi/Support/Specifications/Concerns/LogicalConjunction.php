<?php

declare(strict_types=1);

namespace App\Nodifi\Support\Specifications\Concerns;

use App\Nodifi\Support\Specifications\Contracts\Specification;
use App\Nodifi\Support\Specifications\Specifications\AndSpecification;
use App\Nodifi\Support\Specifications\Specifications\GroupSpecification;
use App\Nodifi\Support\Specifications\Specifications\OrSpecification;

trait LogicalConjunction
{
    public function and(Specification|iterable|callable|null $validation): Specification
    {
        if (is_null($validation)) {
            return $this;
        }

        if (is_callable($validation)) {
            return $this->and($validation(new GroupSpecification()));
        }

        if (is_iterable($validation)) {
            return array_reduce(
                array: iterator_to_array($validation),
                callback: fn ($acc, $cur) => $acc->and($cur),
                initial: $this,
            );
        }

        return new AndSpecification($this, $validation);
    }

    public function or(Specification|iterable|callable|null $validation): Specification
    {
        if (is_null($validation)) {
            return $this;
        }

        if (is_callable($validation)) {
            return $this->or($validation(new GroupSpecification()));
        }

        if (is_iterable($validation)) {
            return array_reduce(
                array: iterator_to_array($validation),
                callback: fn ($acc, $cur) => $acc->or($cur),
                initial: $this,
            );
        }

        return new OrSpecification($this, $validation);
    }

    public function if(bool $value, Specification|iterable|callable|null $validation): Specification
    {
        return $value ? $this->and($validation) : $this;
    }

    public function unless(bool $value, Specification|iterable|callable|null $validation): Specification
    {
        return $this->if(! $value, $validation);
    }
}
