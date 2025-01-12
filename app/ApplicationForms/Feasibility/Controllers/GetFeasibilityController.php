<?php

declare(strict_types=1);

namespace App\ApplicationForms\Feasibility\Controllers;

use App\ApplicationForms\Feasibility\Data\FeasibilityData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;

class GetFeasibilityController extends Controller
{
    public function __invoke(Application $application)
    {
        return FeasibilityData::from($application);
    }
}
