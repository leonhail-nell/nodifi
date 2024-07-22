<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Part;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetNodeController extends Controller
{
    #[Operation('Get Node')]
    #[Tag(ApiGroup::ApplicationFormsRoleTree->value)]
    #[Response(NodeData::class)]
    public function __invoke(Application $application, Part $part)
    {
        $this->authorize('view', $application);

        return NodeData::from($part);
    }
}
