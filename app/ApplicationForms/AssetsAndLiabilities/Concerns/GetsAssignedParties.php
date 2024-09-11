<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Concerns;

use App\Enums\Kind;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Illuminate\Support\Collection;

trait GetsAssignedParties
{
    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Models\Application\Person>|\Illuminate\Support\Collection<array-key, \App\Models\Application\Business>
     */
    public function parties(string $assignedToKind, ?array $assignedTo = []): Collection
    {
        return match ($assignedToKind === Kind::Business->value) {
            true => Business::whereIn('id', $assignedTo)->get(),
            default => Person::whereIn('id', $assignedTo)->get()
        };
    }
}
