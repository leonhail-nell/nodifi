<?php

declare(strict_types=1);

namespace App\ApplicationForms\References\Controllers;

use App\ApplicationForms\References\Actions\CreateOrUpdateReference;
use App\ApplicationForms\References\Data\Responses\ReferenceData;
use App\ApplicationForms\References\Requests\UpdateReferenceRequest;
use App\Data\Applications\AddressData;
use App\Models\Application\Application;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Relationship;

class UpdateReferenceController
{
    public function __invoke(
        UpdateReferenceRequest $request,
        Application $application,
        Reference $reference,
        CreateOrUpdateReference $updateReference,
    ) {
        return ReferenceData::from($updateReference(
            application: $application,
            reference: $reference,
            kind: Kinds\Reference::tryFrom($request->input('kindId')),
            relationship: Relationship::tryFrom($request->input('relationship')),
            name: $request->input('name'),
            businessName: $request->input('businessName'),
            phone: $request->input('phone'),
            email: $request->input('email'),
            address: AddressData::fromUpdateReferenceRequest($request),
        ));
    }
}
