<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\RoleTreeData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;

class GetRoleTreeController extends Controller
{
    public function __invoke(Application $application)
    {
        return RoleTreeData::from($application);
    }
}
