<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialAsset\EntityStructure\Http\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;
use Illuminate\Http\Response;

class GetRoleTreeController extends Controller
{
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
