<?php

declare(strict_types=1);

namespace App\Crm\Collections\Http\Controllers;

use App\Crm\Collections\Http\Requests\CreateCollectionRequest;

final readonly class CreateCollectionController
{
    public function __invoke(
        CreateCollectionRequest $request,
    ) {
        $collection = $request
            ->authenticatedUser()
            ->defaultGroupOrFail()
            ->collections()
            ->create([
                'owning_user_id' => $request->authenticatedUser()->id,
                'name' => $request->input('name'),
                'summary' => $request->input('groupSummary'),
            ]);

        // TODO: Return HomeData or some other DTO that contains the ID so we can navigate on the FE
        return response(['id' => $collection->id], 201);
    }
}
