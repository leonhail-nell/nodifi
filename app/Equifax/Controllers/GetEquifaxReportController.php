<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Requests\ShowEquifaxReportRequest;
use App\Models\Application\EquifaxReport;

class GetEquifaxReportController
{
    public function __invoke(
        ShowEquifaxReportRequest $request,
        EquifaxReport $equifax,
    ) {
        return EquifaxReportData::fromModel($equifax);
    }
}
