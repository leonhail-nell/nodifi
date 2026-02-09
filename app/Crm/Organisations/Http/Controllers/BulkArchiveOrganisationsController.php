<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Http\Requests\BulkOrganisationsRequest;
use App\Data\Applications\BulkResultData;
use App\Models\Crm\Organisation;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Gate;

final readonly class BulkArchiveOrganisationsController
{
    public function __invoke(BulkOrganisationsRequest $request): BulkResultData
    {
        $organisations = Organisation::whereIn('id', $request->input('organisations'))->get();

        foreach ($organisations as $organisation) {
            Gate::forUser($request->authenticatedUser())->authorize('update', $organisation);
        }

        return BulkResultData::fromAffected(
            Organisation::whereIn('id', $organisations->pluck('id'))
                ->notArchived()
                ->update(['archived_at' => Date::now()])
        );
    }
}
