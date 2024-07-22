<?php

declare(strict_types=1);

namespace App\ApplicationForms\References\Controllers;

use App\ApplicationForms\References\Data\Responses\ReferenceData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Reference;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetReferenceController
{
    #[Operation('Get Reference')]
    #[Tag(ApiGroup::ApplicationFormsReferences->value)]
    #[Response(ReferenceData::class)]
    public function __invoke(Application $application, Reference $reference)
    {
        return ReferenceData::fromReference($reference);
    }
}
