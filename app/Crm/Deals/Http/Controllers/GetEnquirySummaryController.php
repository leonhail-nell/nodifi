<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\EnquirySummaryData;
use App\Models\Application\Application;

final readonly class GetEnquirySummaryController
{
    public function __invoke(Application $application)
    {
        return EnquirySummaryData::fromApplication($application);
    }
}
