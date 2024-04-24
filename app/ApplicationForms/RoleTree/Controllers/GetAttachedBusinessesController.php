<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\ApplicationForms\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetAttachedBusinessesController
{
    #[Operation('Get Businesses Attached the Role Tree')]
    #[Tag(ApiGroup::RoleTree->value)]
    #[Response(BusinessData::class, isCollection: true)]
    public function __invoke(Application $application)
    {
        return BusinessData::collection(
            PartTree::make($application)->businesses()
        );
    }
}
