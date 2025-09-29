<?php

declare(strict_types=1);

namespace App\Equifax\Actions;

use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Jobs\SubmitBeneficialOwner;
use App\Jobs\SubmitCompanyFileCurrent;
use App\Jobs\SubmitEquifaxApply;
use App\Jobs\SubmitPpsr;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\EquifaxReport;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\User;
use Illuminate\Contracts\Support\Arrayable;
use RuntimeException;

final readonly class CreateEquifaxReport
{
    public function __invoke(
        ReportType $reportType,
        User $owner,
        Arrayable $request,
        string $description,
        ?string $name = null,
        ?Application $application = null,
        Person|Business|Purchase|null $for = null,
    ): EquifaxReport {
        $equifaxReport = EquifaxReport::create([
            'user_id' => $owner->id,
            'group_id' => $owner->default_group_id,
            'status' => Status::Pending,
            'report_type' => $reportType,
            'price' => $reportType->toProduct()->price(),
            'form_request' => $request->toArray(),
            'name' => $name,
            'description' => $description,
        ]);

        if (filled($application)) {
            $equifaxReport->application()->associate($application)->save();
        }

        if (filled($for)) {
            $for->equifaxReports()->attach($equifaxReport);
        }

        $this->dispatchEquifaxReport($equifaxReport);

        return $equifaxReport->refresh();
    }

    private function dispatchEquifaxReport(EquifaxReport $equifaxReport): void
    {
        match ($equifaxReport->report_type) {
            ReportType::PpsrSearch => SubmitPpsr::dispatch($equifaxReport),
            ReportType::Apply,
            ReportType::CommercialApply => SubmitEquifaxApply::dispatch($equifaxReport),
            ReportType::CompanyBeneficialOwnership => SubmitBeneficialOwner::dispatch($equifaxReport),
            ReportType::CompanyFileCurrent => SubmitCompanyFileCurrent::dispatch($equifaxReport),
            default => throw new RuntimeException(
                sprintf(
                    'Equifax report type %s not supported for submission',
                    $equifaxReport->report_type->value
                )
            ),
        };
    }
}
