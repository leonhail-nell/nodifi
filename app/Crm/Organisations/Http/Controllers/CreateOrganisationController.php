<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Jobs\CreateBoxFolderForCrmEntity;
use App\Crm\Organisations\Actions\CreateOrganisation;
use App\Crm\Organisations\Data\Responses\OrganisationData;
use App\Crm\Organisations\Exceptions\UnacknowledgedDuplicateOrganisationException;
use App\Crm\Organisations\Http\Requests\SaveOrganisationRequest;
use App\Enums\TrustType;
use App\Nodifi\Enum\Kinds;
use Illuminate\Validation\ValidationException;

class CreateOrganisationController
{
    public function __invoke(
        SaveOrganisationRequest $request,
        CreateOrganisation $action,
    ) {
        try {
            $organisation = $action->__invoke(
                ownedByUser: $request->authenticatedUser(),
                ownedByBrokerGroup: $request->authenticatedUser()->defaultGroupOrFail(),
                entityType: Kinds\Business::from($request->input('entityType')),
                duplicatesChecked: $request->boolean('duplicatesChecked'),
                trustType: $request->input('trustType') ? TrustType::from($request->input('trustType')) : null,
                abn: $request->input('abn'),
                acn: $request->input('acn'),
                legalName: $request->input('legalName'),
                businessName: $request->input('businessName'),
            );

            CreateBoxFolderForCrmEntity::dispatch($organisation);

            return OrganisationData::fromOrganisation($organisation);
        } catch (UnacknowledgedDuplicateOrganisationException) {
            throw ValidationException::withMessages([
                'duplicatesChecked' => 'The duplicates checked field must be accepted as this organisation has duplicates.',
            ]);
        }
    }
}
