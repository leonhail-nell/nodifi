<?php

declare(strict_types=1);

namespace App\Crm\Collections\Http\Controllers;

use App\Crm\Http\Requests\ChangeOwnerRequest;
use App\Models\Crm\Collection;
use Illuminate\Http\Response;

final readonly class ChangeOwnerController
{
    public function __invoke(
        ChangeOwnerRequest $request,
        Collection $collection,
    ): Response {
        $collection->owner()->associate($request->newOwner());
        $collection->save();

        return response()->noContent();
    }
}
