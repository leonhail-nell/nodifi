<?php

declare(strict_types=1);

namespace App\Crm\Collections\Http\Controllers;

use App\Crm\Collections\Http\Requests\AddCollectionMembersRequest;
use App\Models\Crm\Collection;

final readonly class AddCollectionMembersController
{
    public function __invoke(
        AddCollectionMembersRequest $request,
        Collection $collection,
    ) {
        $collection
            ->individualMembers()
            ->syncWithoutDetaching($request->array('individualIds'));

        return response()->noContent();
    }
}
