<?php

declare(strict_types=1);

namespace App\ApplicationForms\References\Controllers;

use App\ApplicationForms\References\Data\Responses\ReferenceData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetReferencesController
{
    #[Operation('Get References')]
    #[Tag(ApiGroup::ApplicationFormsReferences->value)]
    #[Response(ReferenceData::class, isCollection: true)]
    public function __invoke(Application $application)
    {
        return ReferenceData::collection($application
            ->references
        );
    }
}
