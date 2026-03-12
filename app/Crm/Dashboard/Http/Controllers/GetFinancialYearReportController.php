<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Actions\Reports\FinancialYearAmountFinancedReport;
use App\Crm\Actions\Reports\FinancialYearCommissionReport;
use App\Crm\Actions\Reports\FinancialYearNewDealsReport;
use App\Crm\Actions\Reports\FinancialYearSettlementsReport;
use App\Crm\Dashboard\Data\Responses\FinancialYearReportData;
use App\Crm\Dashboard\Http\Requests\GetFinancialYearReportRequest;
use App\Data\Charts\CategoricalData;
use App\User;

final readonly class GetFinancialYearReportController
{
    public function __invoke(
        GetFinancialYearReportRequest $request,
        FinancialYearNewDealsReport $financialYearNewDealsReport,
        FinancialYearSettlementsReport $financialYearSettlementsReport,
        FinancialYearAmountFinancedReport $financialYearAmountFinanced,
        FinancialYearCommissionReport $financialYearCommission,
    ) {
        $user = $request->authenticatedUser();

        $brokers = $request->filled('userIds')
            ? User::query()
                ->accessible($user)
                ->whereIn('id', $request->input('userIds'))
                ->get()
            : null;

        return new FinancialYearReportData(
            newDeals: CategoricalData::fromNestedTuples($financialYearNewDealsReport->__invoke(
                brokerGroup: $user->defaultGroupOrFail(),
                brokers: $brokers,
            )),
            settlements: CategoricalData::fromNestedTuples($financialYearSettlementsReport->__invoke(
                brokerGroup: $user->defaultGroupOrFail(),
                brokers: $brokers,
            )),
            amountFinanced: CategoricalData::fromNestedTuples($financialYearAmountFinanced->__invoke(
                brokerGroup: $user->defaultGroupOrFail(),
                brokers: $brokers,
            )),
            commission: CategoricalData::fromNestedTuples($financialYearCommission->__invoke(
                brokerGroup: $user->defaultGroupOrFail(),
                brokers: $brokers,
            )),
        );
    }
}
