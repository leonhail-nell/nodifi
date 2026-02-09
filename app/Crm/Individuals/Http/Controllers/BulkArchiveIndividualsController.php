<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Http\Requests\BulkIndividualsRequest;
use App\Data\Applications\BulkResultData;
use App\Models\Crm\Individual;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Gate;

final readonly class BulkArchiveIndividualsController
{
    public function __invoke(BulkIndividualsRequest $request): BulkResultData
    {
        $individuals = Individual::whereIn('id', $request->input('individuals'))->get();

        foreach ($individuals as $individual) {
            Gate::forUser($request->authenticatedUser())->authorize('update', $individual);
        }

        return BulkResultData::fromAffected(
            Individual::whereIn('id', $individuals->pluck('id'))
                ->notArchived()
                ->update(['archived_at' => Date::now()])
        );
    }
}
