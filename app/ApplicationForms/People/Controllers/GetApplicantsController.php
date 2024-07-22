<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetApplicantsController
{
    #[Operation(
        name: 'Get Applicants',
        description: 'Returns people who are directly attached to the application loan.'
    )]
    #[Tag(ApiGroup::ApplicationFormsPeople->value)]
    #[Response(NodeData::class, isCollection: true)]
    public function __invoke(
        Application $application,
    ) {
        return NodeData::collection(
            $application
                ->loan
                ->childParts
                ->filter->isPeople()
                ->values()
        );
    }
}
