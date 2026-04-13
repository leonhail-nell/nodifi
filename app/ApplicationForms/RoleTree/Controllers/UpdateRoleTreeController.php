<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\RoleTreeData;
use App\Models\Application\Application;
use Illuminate\Http\Request;

class UpdateRoleTreeController
{
    public function __invoke(Request $request, Application $application)
    {
        if ($request->has('consolidatedGroupName')) {
            $application->loan->consolidated_group_name = $request->input('consolidatedGroupName');
        }

        return RoleTreeData::from($application);
    }
}
