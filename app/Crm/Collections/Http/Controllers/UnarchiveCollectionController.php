<?php

declare(strict_types=1);

namespace App\Crm\Collections\Http\Controllers;

use App\Models\Crm\Collection;

final readonly class UnarchiveCollectionController
{
    public function __invoke(Collection $collection)
    {
        $collection->unarchive();

        return response()->noContent();
    }
}
