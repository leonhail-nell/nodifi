<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Data\Applications\ApplicationAttributionData;
use App\Models\Application\Application;
use Illuminate\Http\Request;

final class GetApplicationAttributionController
{
    public function __invoke(Request $request, Application $application): ApplicationAttributionData
    {
        return ApplicationAttributionData::fromApplication($application);
    }
}
