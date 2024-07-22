<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\Data\Responses\PersonData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetAttachedPeopleController
{
    #[Operation('Get People Attached the Role Tree')]
    #[Tag(ApiGroup::ApplicationFormsRoleTree->value)]
    #[Response(PersonData::class, isCollection: true)]
    public function __invoke(Application $application)
    {
        return PersonData::collection(
            PartTree::make($application)->people()
        );
    }
}
