<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Actions\CheckForDuplicates;
use App\Crm\Organisations\Data\Responses\DuplicateData;
use App\Crm\Organisations\Http\Requests\SaveOrganisationRequest;
use RuntimeException;

class GetDuplicatesController
{
    public function __invoke(
        SaveOrganisationRequest $request,
        CheckForDuplicates $checkForDuplicates,
    ) {
        throw_if(
            is_null($request->authenticatedUser()->defaultGroup),
            new RuntimeException()
        );

        return $checkForDuplicates
            ->__invoke(
                ownedByBrokerGroup: $request->authenticatedUser()->defaultGroup,
                abn: $request->input('abn'),
                acn: $request->input('acn'),
                legalName: $request->input('legalName'),
                businessName: $request->input('businessName'),
            )
            ->map(DuplicateData::fromOrganisation(...));
    }
}
