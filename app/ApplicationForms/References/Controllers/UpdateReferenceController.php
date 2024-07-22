<?php

declare(strict_types=1);

namespace App\ApplicationForms\References\Controllers;

use App\ApplicationForms\References\Actions\CreateOrUpdateReference;
use App\ApplicationForms\References\Data\Responses\ReferenceData;
use App\ApplicationForms\References\Requests\UpdateReferenceRequest;
use App\Data\Applications\AddressData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Relationship;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class UpdateReferenceController
{
    #[Operation('Update Reference')]
    #[Tag(ApiGroup::ApplicationFormsReferences->value)]
    #[Response(ReferenceData::class)]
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
