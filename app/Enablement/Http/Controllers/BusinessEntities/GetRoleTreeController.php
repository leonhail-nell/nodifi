<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\BusinessEntities;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;

class GetRoleTreeController extends Controller
{
    #[Attributes\Operation('Get Role Tree')]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(NodeData::class)]
    public function __invoke(Application $application)
    {
        abort_unless(
            $application->loan?->isCommercial() ?: false,
            Response::HTTP_FORBIDDEN
        );

        abort_unless(
            filled($primaryStructure = PartTree::make($application)->primaryStructure()),
            Response::HTTP_NOT_FOUND
        );

        return NodeData::fromPart(
            $primaryStructure
        );
    }
}
