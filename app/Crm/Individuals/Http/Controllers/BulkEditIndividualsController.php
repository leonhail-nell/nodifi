<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Http\Requests\BulkEditIndividualsRequest;
use App\Data\Applications\BulkResultData;
use App\Models\Crm\Individual;
use Illuminate\Support\Facades\Gate;

final readonly class BulkEditIndividualsController
{
    /**
     * Roles are computed from relationships, not stored directly.
     * Returns 0 affected until role editing is implemented.
     */
    public function __invoke(BulkEditIndividualsRequest $request): BulkResultData
    {
        $individuals = Individual::whereIn('id', $request->input('individuals'))->get();

        foreach ($individuals as $individual) {
            Gate::forUser($request->authenticatedUser())->authorize('update', $individual);
        }

        return BulkResultData::fromAffected(0);
    }
}
