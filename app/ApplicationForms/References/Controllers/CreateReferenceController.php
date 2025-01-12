<?php

declare(strict_types=1);

namespace App\ApplicationForms\References\Controllers;

use App\ApplicationForms\References\Actions\CreateOrUpdateReference;
use App\ApplicationForms\References\Data\Responses\ReferenceData;
use App\ApplicationForms\References\Requests\UpdateReferenceRequest;
use App\Data\Applications\AddressData;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Reference;
use App\Nodifi\Enum\Values\Relationship;

class CreateReferenceController
{
    public function __invoke(
        UpdateReferenceRequest $request,
        Application $application,
        CreateOrUpdateReference $createReference,
    ) {
        return ReferenceData::from($createReference(
            application: $application,
            kind: Reference::tryFrom($request->input('kindId')),
            relationship: Relationship::tryFrom($request->input('relationship')),
            name: $request->input('name'),
            businessName: $request->input('businessName'),
            phone: $request->input('phone'),
            email: $request->input('email'),
            address: AddressData::fromUpdateReferenceRequest($request),
        ));
    }
}
