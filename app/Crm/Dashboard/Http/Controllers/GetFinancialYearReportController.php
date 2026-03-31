<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Actions\Reports\FinancialYearAmountFinancedReport;
use App\Crm\Actions\Reports\FinancialYearCommissionReport;
use App\Crm\Actions\Reports\FinancialYearNewDealsReport;
use App\Crm\Actions\Reports\FinancialYearSettlementsReport;
use App\Crm\Dashboard\Data\Responses\FinancialYearReportData;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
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

        $introducerGroups = $request->introducerGroups(
            user: $user,
            introducerType: IntroducerFilterType::tryFromNull($request->input('introducerType')),
            introducerGroupIds: $request->collect('introducerGroupIds')
        );

        $groupByIntroducer = $request->boolean('groupByIntroducer');

        return new FinancialYearReportData(
            newDeals: CategoricalData::fromNestedTuples($financialYearNewDealsReport->__invoke(
                brokerGroup: $user->defaultGroupOrFail(),
                brokers: $brokers,
                introducerGroups: $introducerGroups,
                groupByIntroducer: $groupByIntroducer,
            )),
            settlements: CategoricalData::fromNestedTuples($financialYearSettlementsReport->__invoke(
                brokerGroup: $user->defaultGroupOrFail(),
                brokers: $brokers,
                introducerGroups: $introducerGroups,
                groupByIntroducer: $groupByIntroducer,
            )),
            amountFinanced: CategoricalData::fromNestedTuples($financialYearAmountFinanced->__invoke(
                brokerGroup: $user->defaultGroupOrFail(),
                brokers: $brokers,
                introducerGroups: $introducerGroups,
                groupByIntroducer: $groupByIntroducer,
            )),
            commission: CategoricalData::fromNestedTuples($financialYearCommission->__invoke(
                brokerGroup: $user->defaultGroupOrFail(),
                brokers: $brokers,
                introducerGroups: $introducerGroups,
                groupByIntroducer: $groupByIntroducer,
            )),
        );
    }
}
