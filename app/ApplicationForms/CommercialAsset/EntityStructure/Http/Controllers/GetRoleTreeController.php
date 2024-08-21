<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialAsset\EntityStructure\Http\Controllers;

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
    #[Attributes\Tag(ApiGroup::ApplicationFormsCommercialAsset->value)]
    #[Attributes\Response(NodeData::class)]
    public function __invoke(Application $application)
    {
        abort_unless(
            $primaryStructure = PartTree::make($application)->primaryStructure(),
            Response::HTTP_NOT_FOUND
        );

        return NodeData::fromPart(
            $primaryStructure
        );
    }
}
