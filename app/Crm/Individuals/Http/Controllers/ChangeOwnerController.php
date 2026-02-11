<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Http\Requests\ChangeOwnerRequest;
use App\Models\Crm\Individual;
use Illuminate\Http\Response;

final readonly class ChangeOwnerController
{
    public function __invoke(
        ChangeOwnerRequest $request,
        Individual $individual,
    ): Response {
        $individual->owner()->associate($request->newOwner());
        $individual->save();

        return response()->noContent();
    }
}
