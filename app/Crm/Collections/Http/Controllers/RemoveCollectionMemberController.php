<?php

declare(strict_types=1);

namespace App\Crm\Collections\Http\Controllers;

use App\Models\Crm\Collection;
use App\Models\Crm\Individual;

final readonly class RemoveCollectionMemberController
{
    public function __invoke(
        Collection $collection,
        Individual $individual,
    ) {
        $collection->individualMembers()->detach($individual);

        return response()->noContent();
    }
}
