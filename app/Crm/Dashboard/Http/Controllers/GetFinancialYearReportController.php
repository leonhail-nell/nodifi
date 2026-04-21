<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Actions\Reports\FinancialYearAmountFinancedReport;
use App\Crm\Actions\Reports\FinancialYearCommissionReport;
use App\Crm\Actions\Reports\FinancialYearNetCommissionReport;
use App\Crm\Actions\Reports\FinancialYearNewDealsReport;
use App\Crm\Actions\Reports\FinancialYearPartnerSplitReport;
use App\Crm\Actions\Reports\FinancialYearSettlementsReport;
use App\Crm\Dashboard\Data\Responses\FinancialYearReportData;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Crm\Dashboard\Http\Requests\GetFinancialYearReportRequest;
use App\Data\Charts\CategoricalData;

final readonly class GetFinancialYearReportController
{
    public function __invoke(
        GetFinancialYearReportRequest $request,
        FinancialYearNewDealsReport $financialYearNewDealsReport,
        FinancialYearSettlementsReport $financialYearSettlementsReport,
        FinancialYearAmountFinancedReport $financialYearAmountFinanced,
        FinancialYearCommissionReport $financialYearCommission,
        FinancialYearPartnerSplitReport $financialYearPartnerSplit,
        FinancialYearNetCommissionReport $financialYearNetCommission,
    ) {
        $user = $request->authenticatedUser();
        $introducerFilterType = IntroducerFilterType::tryFromNull($request->input('introducerType'));

        $brokers = $request->brokers(
            user: $user,
            userIds: $request->collect('userIds'),
            introducerFilterType: $introducerFilterType,
        );
        $introducerGroups = $request->introducerGroups(
            user: $user,
            introducerType: $introducerFilterType,
            introducerGroupIds: $request->collect('introducerGroupIds'),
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
            partnerSplit: $groupByIntroducer
                ? CategoricalData::fromNestedTuples($financialYearPartnerSplit->__invoke(
                    brokerGroup: $user->defaultGroupOrFail(),
                    introducerGroups: $introducerGroups,
                ))
                : null,
            netCommission: $groupByIntroducer
                ? CategoricalData::fromNestedTuples($financialYearNetCommission->__invoke(
                    brokerGroup: $user->defaultGroupOrFail(),
                    introducerGroups: $introducerGroups,
                ))
                : null,
        );
    }
}
