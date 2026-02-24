<?php

declare(strict_types=1);

namespace App\ApplicationForms\EntityStructure\Controllers;

use App\ApplicationForms\EntityStructure\Actions\AddPersonToEntityStructure;
use App\ApplicationForms\EntityStructure\Requests\AddPersonToEntityStructureRequest;
use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Crm\Individuals\Exceptions\UnacknowledgedDuplicateIndividualException;
use App\Enums\ApplicableEntityType;
use App\Models\Application\Application;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds;
use Illuminate\Validation\ValidationException;

final readonly class AddPersonToEntityStructureController
{
    public function __invoke(
        AddPersonToEntityStructureRequest $request,
        Application $application,
        Part $part,
        AddPersonToEntityStructure $addPersonToEntityStructure,
    ) {
        try {
            return NodeData::from($addPersonToEntityStructure->__invoke(
                application: $application,
                authenticatedUser: $request->authenticatedUser(),
                firstName: $request->input('firstName'),
                lastName: $request->input('lastName'),
                mobile: $request->input('phone'),
                email: $request->input('email'),
                partKind: Kinds\Part::from($request->input('partKindId')),
                applicableEntityType: $request->enum('applicableEntityType', ApplicableEntityType::class),
                entityId: $request->input('entityId'),
                duplicateChecked: $request->boolean('duplicateChecked'),
                parent: $part,
            ));
        } catch (UnacknowledgedDuplicateIndividualException) {
            throw ValidationException::withMessages([
                'duplicateChecked' => 'You must acknowledge duplicates before creating an individual.',
            ]);
        }
    }
}
