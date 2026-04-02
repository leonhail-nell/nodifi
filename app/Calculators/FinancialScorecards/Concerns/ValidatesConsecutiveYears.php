<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Concerns;

use Illuminate\Support\Collection;

trait ValidatesConsecutiveYears
{
    /**
     * Determine if a collection of items contains at least the given number
     * of consecutive years when plucking the year from each item.
     *
     * @param  \Illuminate\Support\Collection<array-key, mixed>  $items
     * @param  int<1, max>  $requiredConsecutive
     */
    protected static function hasMinimumConsecutiveYears(Collection $items, int $requiredConsecutive, string $yearKey = 'year'): bool
    {
        $years = $items->pluck($yearKey)
            ->map(fn ($year) => (int) $year)
            ->unique()
            ->sort()
            ->values();

        return $years->sliding($requiredConsecutive)
            ->contains(fn ($window) => ($window->last() - $window->first()) === ($requiredConsecutive - 1));
    }
}
