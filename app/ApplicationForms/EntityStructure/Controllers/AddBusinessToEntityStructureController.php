<?php

declare(strict_types=1);

namespace App\ApplicationForms\EntityStructure\Controllers;

use App\ApplicationForms\EntityStructure\Actions\AddBusinessToEntityStructure;
use App\ApplicationForms\EntityStructure\Requests\AddBusinessToEntityStructureRequest;
use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Enums\ApplicableEntityType;
use App\Enums\TrustType;
use App\Models\Application\Application;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds;

final readonly class AddBusinessToEntityStructureController
{
    public function __invoke(
        AddBusinessToEntityStructureRequest $request,
        Application $application,
        Part $part,
        AddBusinessToEntityStructure $addBusinessToEntityStructure,
    ) {
        return NodeData::from($addBusinessToEntityStructure->__invoke(
            application: $application,
            authenticatedUser: $request->authenticatedUser(),
            partKind: Kinds\Part::from($request->input('partKindId')),
            entityName: $request->input('entityName'),
            abn: $request->input('abn'),
            acn: $request->input('acn'),
            entityType: $request->filled('entityType') ? Kinds\Business::from($request->input('entityType')) : null,
            applicableEntityType: $request->enum('organisationType', ApplicableEntityType::class),
            entityId: $request->input('entityId'),
            trustType: TrustType::tryFromNull($request->input('trustType')),
            parent: $part,
        ));
    }
}
