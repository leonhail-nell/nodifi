<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Actions\CheckForDuplicates;
use App\Crm\Individuals\Data\Responses\DuplicateData;
use App\Crm\Individuals\Http\Requests\GetDuplicatesRequest;

final readonly class GetDuplicatesController
{
    public function __invoke(
        GetDuplicatesRequest $request,
        CheckForDuplicates $checkForDuplicates,
    ) {
        return $checkForDuplicates->__invoke(
            ownedByBrokerGroup: $request->authenticatedUser()->defaultGroupOrFail(),
            firstName: $request->query('firstName'),
            lastName: $request->query('lastName'),
            phone: $request->query('phone'),
            email: $request->query('email'),
        )->map(DuplicateData::fromIndividual(...));
    }
}
