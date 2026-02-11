<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Http\Requests\ChangeOwnerRequest;
use App\Models\Crm\Organisation;
use Illuminate\Http\Response;

final readonly class ChangeOwnerController
{
    public function __invoke(
        ChangeOwnerRequest $request,
        Organisation $organisation,
    ): Response {
        $organisation->owner()->associate($request->newOwner());
        $organisation->save();

        return response()->noContent();
    }
}
