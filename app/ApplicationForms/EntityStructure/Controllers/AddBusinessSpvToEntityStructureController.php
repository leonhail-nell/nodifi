<?php

declare(strict_types=1);

namespace App\ApplicationForms\EntityStructure\Controllers;

use App\ApplicationForms\EntityStructure\Actions\AddBusinessToEntityStructure;
use App\ApplicationForms\EntityStructure\Requests\AddBusinessSpvOrGuarantorToEntityStructureRequest;
use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Crm\Organisations\Exceptions\UnacknowledgedDuplicateOrganisationException;
use App\Enums\ApplicableEntityType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use Illuminate\Validation\ValidationException;

final readonly class AddBusinessSpvToEntityStructureController
{
    public function __invoke(
        AddBusinessSpvOrGuarantorToEntityStructureRequest $request,
        Application $application,
        AddBusinessToEntityStructure $addBusinessToEntityStructure,
    ) {
        try {
            return NodeData::from($addBusinessToEntityStructure->__invoke(
                application: $application,
                authenticatedUser: $request->authenticatedUser(),
                partKind: Kinds\Part::specialPurposeVehicle(),
                entityName: $request->input('entityName'),
                abn: $request->input('abn'),
                acn: $request->input('acn'),
                entityType: $request->filled('entityType') ? Kinds\Business::from($request->input('entityType')) : null,
                applicableEntityType: $request->enum('organisationType', ApplicableEntityType::class),
                entityId: $request->input('entityId'),
                duplicateChecked: $request->boolean('duplicateChecked'),
                purpose: $request->input('purpose'),
            ));
        } catch (UnacknowledgedDuplicateOrganisationException) {
            throw ValidationException::withMessages([
                'duplicateChecked' => 'The duplicates checked field must be accepted as this organisation has duplicates.',
            ]);
        }
    }
}
