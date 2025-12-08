<?php

declare(strict_types=1);

namespace App\Models\Application\Concerns;

use App\Models\Application\Business;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\Reference;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;

trait AttachesToPartTree
{
    /**
     * Detects if adding the $this model to the $parent model would create
     * a cyclic dependency.
     */
    public function detectCyclicDependency(Person|Business|Reference|Loan|Organisation|Individual|null $parent): bool
    {
        return match (true) {
            is_null($parent?->parentParts) || $parent->parentParts->isEmpty() => false,
            $parent->id === $this->id => true,
            default => $parent->parentParts->reduce(
                fn ($acc, $part) => $acc || (filled($part->parent) && $this->detectCyclicDependency($part->parent)),
                false
            ),
        };
    }
}
