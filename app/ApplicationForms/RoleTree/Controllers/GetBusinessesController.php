<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\BusinessEntityData;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetBusinessesController
{
    #[Operation('Get Orphaned Businesses')]
    #[Tag('Application Steps')]
    #[Response(BusinessEntityData::class)]
    public function __invoke(Application $application)
    {
        return BusinessEntityData::collection(
            $application->businesses()->orphaned()->get()
        );
    }
}
