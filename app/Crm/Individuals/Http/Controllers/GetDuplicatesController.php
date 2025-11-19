<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Actions\CheckForDuplicates;
use App\Crm\Individuals\Data\Responses\DuplicateData;
use App\Crm\Individuals\Http\Requests\GetDuplicatesRequest;
use RuntimeException;

final readonly class GetDuplicatesController
{
    public function __invoke(
        GetDuplicatesRequest $request,
        CheckForDuplicates $checkForDuplicates,
    ) {
        throw_if(
            is_null($request->authenticatedUser()->defaultGroup),
            new RuntimeException()
        );

        return $checkForDuplicates->__invoke(
            ownedByBrokerGroup: $request->authenticatedUser()->defaultGroup,
            firstName: $request->query('firstName'),
            lastName: $request->query('lastName'),
            phone: $request->query('phone'),
            email: $request->query('email'),
        )->map(DuplicateData::fromIndividual(...));
    }
}
