<?php

declare(strict_types=1);

namespace App\Concerns;

/**
 * Lovingly borrowed from Brendt Roos.
 *
 * This trait allows us to clone a readonly class, changing only
 * some of the properties on it and keeping the existing ones.
 *
 * @link https://www.youtube.com/watch?v=HW4o1K2us2E
 */
trait Cloneable
{
    public function with(...$properties): static
    {
        $properties += (array) $this;

        return new static(
            ...$properties
        );
    }
}
