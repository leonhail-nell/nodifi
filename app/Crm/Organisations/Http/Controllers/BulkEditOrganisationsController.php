<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Http\Requests\BulkEditOrganisationsRequest;
use App\Data\Applications\BulkResultData;
use App\Models\Crm\Organisation;
use Illuminate\Support\Facades\Gate;

final readonly class BulkEditOrganisationsController
{
    /**
     * Roles are computed from relationships, not stored directly.
     * Returns 0 affected until role editing is implemented.
     */
    public function __invoke(BulkEditOrganisationsRequest $request): BulkResultData
    {
        $organisations = Organisation::whereIn('id', $request->input('organisations'))->get();

        foreach ($organisations as $organisation) {
            Gate::forUser($request->authenticatedUser())->authorize('update', $organisation);
        }

        return BulkResultData::fromAffected(0);
    }
}
