<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Actions\CreateEquifaxReport;
use App\Equifax\Data\DTO\BusinessReportData;
use App\Equifax\Data\Requests\BusinessFormInput;
use App\Equifax\Enums\Product;
use App\Equifax\Requests\ApplicationBusinessReportRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use App\Values\Acn;

final class SubmitApplicationBusinessReportController extends Controller
{
    public function __invoke(
        ApplicationBusinessReportRequest $request,
        Application $application,
        CreateEquifaxReport $createEquifaxReport,
    ) {
        ($user = $request->authenticatedUser())
            ->can('create', EquifaxReport::class);

        $product = $request->enum('product', Product::class) ?: Product::CompanyBeneficialOwnership;

        return BusinessReportData::fromEquifaxReport(
            $createEquifaxReport->__invoke(
                owner: $user,
                application: $application,
                reportType: $product->toReportType(),
                request: BusinessFormInput::fromApplicationBusinessReportRequest($request),
                name: $request->input('organisationName'),
                description: 'ACN: '.Acn::make($request->input('acn'))->toString(true),
                for: $request->business(),
            )
        );
    }
}
