<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Enums\OrganisationSearchMethod;
use App\Equifax\OrganisationIdentification\Actions\SearchOrganisations;
use App\Equifax\OrganisationIdentification\Data\OrganisationResult;
use App\Equifax\OrganisationIdentification\DTO\OrganisationData;
use App\Equifax\OrganisationIdentification\Enums\OrganisationNumberType;
use App\Equifax\OrganisationIdentification\Requests\OrganisationSearchRequest;
use Illuminate\Validation\ValidationException;

final readonly class GetOrganisationsController
{
    public function __invoke(
        OrganisationSearchRequest $request,
        SearchOrganisations $searchOrganisations,
    ) {
        $equifaxResponse = $searchOrganisations->__invoke(
            $request->enum('searchMethod', OrganisationSearchMethod::class) ?: OrganisationSearchMethod::EntityName,
            $request->input('searchValue', ''),
        );

        throw_if(
            filled($equifaxResponse->errorMessage),
            ValidationException::withMessages([
                'searchValue' => $equifaxResponse->errorMessage,
            ]),
        );

        return $equifaxResponse->organisations
            ->filter(fn (OrganisationResult $organisation) => $organisation->organisationNumberType === OrganisationNumberType::AustralianCompanyNumber)
            ->map(OrganisationData::fromOrganisationResult(...))
            ->values();
    }
}
