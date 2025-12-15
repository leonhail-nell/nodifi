<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Actions\CheckForDuplicates;
use App\Crm\Organisations\Data\Responses\DuplicateData;
use App\Crm\Organisations\Http\Requests\GetDuplicatesRequest;

class GetDuplicatesController
{
    public function __invoke(
        GetDuplicatesRequest $request,
        CheckForDuplicates $checkForDuplicates,
    ) {
        return $checkForDuplicates
            ->__invoke(
                ownedByBrokerGroup: $request->authenticatedUser()->defaultGroupOrFail(),
                abn: $request->input('abn'),
                acn: $request->input('acn'),
                legalName: $request->input('legalName'),
                businessName: $request->input('businessName'),
            )
            ->map(DuplicateData::fromOrganisation(...));
    }
}
