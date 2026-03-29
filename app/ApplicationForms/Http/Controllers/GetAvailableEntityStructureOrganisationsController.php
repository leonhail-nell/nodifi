<?php

declare(strict_types=1);

namespace App\ApplicationForms\Http\Controllers;

use App\ApplicationForms\Actions\GetAvailableEntityStructureOrganisations;
use App\ApplicationForms\Http\Requests\GetAvailableEntityStructureOrganisationsRequest;
use App\Data\ApplicableEntityData;
use App\Enums\TrustType;
use App\Models\Application\Application;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds\Business as KindsBusiness;

final readonly class GetAvailableEntityStructureOrganisationsController
{
    public function __invoke(
        GetAvailableEntityStructureOrganisationsRequest $request,
        Application $application,
        GetAvailableEntityStructureOrganisations $getAvailableOrganisations,
    ) {
        return $getAvailableOrganisations->__invoke(
            application: $application,
            brokerGroup: $application->groupOrFail(),
            isNodifiUser: $request->authenticatedUser()->isNodifiUser(),
            parentPart: $request->filled('parentPartId')
                ? Part::findOrFail($request->string('parentPartId')->value())
                : null,
            partKindId: $request->input('partKindId'),
            excludeRootBusinesses: $request->boolean('excludeRootBusinesses'),
            name: $request->input('entityName'),
            entityType: KindsBusiness::tryFrom($request->input('entityType')),
            abn: $request->input('abn'),
            acn: $request->input('acn'),
            trustType: TrustType::tryFromNull($request->input('trustType')),
        )
            ->map(ApplicableEntityData::fromBusinessOrRow(...))
            ->all();
    }
}
