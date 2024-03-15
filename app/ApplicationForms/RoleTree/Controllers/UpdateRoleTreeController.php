<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\Enums\ApiGroup;
use App\ApplicationForms\RoleTree\Data\Responses\RoleTreeData;
use App\Models\Application\Application;
use App\OpenApi\Attributes;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Request;

class UpdateRoleTreeController
{
    #[Operation('Update Role Tree')]
    #[Tag(ApiGroup::RoleTree->value)]
    #[Attributes\Request([
        'consolidatedGroupName' => 'My Consolidated Group',
    ])]
    #[Response(RoleTreeData::class)]
    public function __invoke(Request $request, Application $application)
    {
        if ($request->has('consolidatedGroupName')) {
            $application->loan->consolidated_group_name = $request->consolidatedGroupName;
        }

        return RoleTreeData::from($application);
    }
}
