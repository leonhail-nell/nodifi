<?php

declare(strict_types=1);

namespace App\Crm\Actions\Reports;

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\ReferralHubAgreement;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\SplitCalculator;
use Illuminate\Support\Collection;

final readonly class FinancialYearNetCommissionReport
{
    public function __construct(
        private FinancialYearIntroducerReport $financialYearIntroducerReport,
    ) {}

    /**
     * @return array<array{0: string, 1: array<array{0: string, 1: float}>}>
     */
    public function __invoke(
        Group $brokerGroup,
        ?Collection $introducerGroups = null,
    ): array {
        return $this->financialYearIntroducerReport->__invoke(
            brokerGroup: $brokerGroup,
            introducerGroups: $introducerGroups,
            getMoney: fn (Application $application, ?ReferralHubAgreement $agreement): Money => is_null($application->loan)
                ? Money::make(0)
                : $application->loan
                    ->total_commissions
                    ->removeGst()
                    ->minus(
                        SplitCalculator::fromLoanAndAgreement($application->loan, $agreement)
                            ->toMoney()
                            ->removeGst()
                    ),
        );
    }
}
