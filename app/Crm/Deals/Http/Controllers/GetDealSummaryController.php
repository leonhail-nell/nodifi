<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\DealSummaryData;
use App\Models\Application\Application;

final readonly class GetDealSummaryController
{
    public function __invoke(Application $application): DealSummaryData
    {
        return DealSummaryData::fromApplication($application);
    }
}
