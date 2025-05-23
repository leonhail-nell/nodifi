<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Data\DTO\BusinessReportData;
use App\Equifax\Enums\ReportType;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

final readonly class GetApplicationBusinessReportController
{
    public function __invoke(
        Request $request,
        Application $application,
        EquifaxReport $equifaxReport,
    ) {
        $request->authenticatedUser()
            ->can('view', [
                $application,
                $equifaxReport,
            ]);

        throw_unless(
            $equifaxReport->report_type === ReportType::CompanyBeneficialOwnership || $equifaxReport->report_type === ReportType::CompanyFileCurrent,
            new BadRequestException('Report provided is not an Company Beneficial Ownership or Company File Current report'),
        );

        return BusinessReportData::fromEquifaxReport($equifaxReport);
    }
}
