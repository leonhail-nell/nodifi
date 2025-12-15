<?php

declare(strict_types=1);

namespace App\Crm\Collections\Http\Controllers;

use App\Crm\Collections\Data\Responses\CollectionMemberRowData;
use App\Models\Crm\Collection;

final readonly class GetCollectionMembersController
{
    public function __invoke(Collection $collection)
    {
        return $collection
            ->individualMembers
            ->sortBy('display_name')
            ->map(CollectionMemberRowData::fromIndividual(...))
            ->values();
    }
}
