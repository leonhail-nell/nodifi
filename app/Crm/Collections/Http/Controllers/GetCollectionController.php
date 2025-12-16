<?php

declare(strict_types=1);

namespace App\Crm\Collections\Http\Controllers;

use App\Crm\Collections\Data\Responses\CollectionData;
use App\Crm\Collections\Http\Requests\GetCollectionsRequest;
use App\Models\Crm\Collection;

final readonly class GetCollectionController
{
    public function __invoke(
        GetCollectionsRequest $request,
        Collection $collection,
    ) {
        return CollectionData::fromCollection($collection);
    }
}
