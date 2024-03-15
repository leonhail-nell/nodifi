<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\Enums\ApiGroup;
use App\ApplicationForms\RoleTree\Data\Responses\PersonEntityData;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetPeopleController
{
    #[Operation('Get Orphaned People')]
    #[Tag(ApiGroup::RoleTree->value)]
    #[Response(PersonEntityData::class)]
    public function __invoke(Application $application)
    {
        return PersonEntityData::collection(
            $application->people()->orphaned()->get()
        );
    }
}
