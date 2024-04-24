<?php

declare(strict_types=1);

namespace App\ApplicationForms\Feasibility\Controllers;

use App\ApplicationForms\Enums\ApiGroup;
use App\ApplicationForms\Feasibility\Data\FeasibilityData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetFeasibilityController extends Controller
{
    #[Operation('Get Feasibility')]
    #[Tag(ApiGroup::Feasibility->value)]
    #[Response(FeasibilityData::class)]
    public function __invoke(Application $application)
    {
        return FeasibilityData::from($application);
    }
}
