<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\RoleTreeData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetRoleTreeController extends Controller
{
    #[Operation('Get Role Tree')]
    #[Tag('Application Forms')]
    #[Response(RoleTreeData::class)]
    public function __invoke(Application $application)
    {
        $this->authorize('view', $application);

        return RoleTreeData::from($application);
    }
}
