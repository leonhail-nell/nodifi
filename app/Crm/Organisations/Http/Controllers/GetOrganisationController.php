<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Data\Responses\OrganisationData;
use App\Models\Crm\Organisation;
use Illuminate\Http\Request;

class GetOrganisationController
{
    public function __invoke(
        Request $request,
        Organisation $organisation,
    ) {
        abort_unless(filled($currentUser = $request->user()), 403);

        activity()
            ->event('viewed')
            ->performedOn($organisation)
            ->causedBy($currentUser)
            ->log('Organisation viewed');

        return OrganisationData::fromOrganisation($organisation);
    }
}
