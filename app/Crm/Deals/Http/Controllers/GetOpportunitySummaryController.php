<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\OpportunitySummaryData;
use App\Models\Application\Application;

final readonly class GetOpportunitySummaryController
{
    public function __invoke(Application $application)
    {
        return OpportunitySummaryData::fromApplication($application);
    }
}
