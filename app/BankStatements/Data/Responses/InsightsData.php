<?php

declare(strict_types=1);

namespace App\BankStatements\Data\Responses;

use App\BankStatements\Data\BankStatementsPayload\KeyValue;
use App\BankStatements\Enums\DecisionMetricId;
use App\Data\Data;
use App\Models\Application\BankStatementRequest;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use InvalidArgumentException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class InsightsData extends Data
{
    public function __construct(
        public string $title,
        public Money $wagesMonthly,
        public Money $centrelinkMonthly,
        public Money $rentDebitsExcludingStrata,
        public Money $rentCreditsSimpleAverage,
        public Money $dishonoursMonthly,
        public Money $overdrawnMonthly,
        public int $daysInNegative,
        public Money $monthlyDiscretionarySpendingTotal,
        public Money $monthlyExpensesSummaryLiving,
        public Money $totalLivingExpensesMonthly,
        /** @var array<KeyValue> */
        public array $saccLoansCountBy30DayPeriods,
        public int $numberOfNonSACCLoans,
        public int $numberOfBNPLProviders,
        public Money $centrelinkIrregularPaymentsMonthly,
        public BigDecimal $gamblingPercentageOfIncome,
        public int $countOfATMWithdrawals,
        public BigDecimal $centrelinkAsAPercentageOfTotalIncome,
        public int $numberOfDishonours,
        public Money $gamblingExpenditureMonthly,
        public Money $creditCardRepaymentsMonthly,
        public Money $debtCollectionConsolidationAndManagementMonthly,
    ) {}

    public static function fromBankStatementRequest(BankStatementRequest $request): self
    {
        throw_unless(
            $payload = $request->callback?->asDto(),
            new InvalidArgumentException("Cannot build insights object as the callback `{$request->callback?->id}` has no payload!")
        );

        return new self(
            title: $request->title,
            wagesMonthly: $payload->findMetricAsMoney(
                DecisionMetricId::WagesMonthly
            ),
            centrelinkMonthly: $payload->findMetricAsMoney(
                DecisionMetricId::CentrelinkMonthly
            ),
            rentDebitsExcludingStrata: $payload->findMetricAsMoney(
                DecisionMetricId::RentDebitsExcludingStrata
            ),
            rentCreditsSimpleAverage: $payload->findMetricAsMoney(
                DecisionMetricId::RentCreditsSimpleAverage
            ),
            dishonoursMonthly: $payload->findMetricAsMoney(
                DecisionMetricId::DishonoursMonthly
            ),
            overdrawnMonthly: $payload->findMetricAsMoney(
                DecisionMetricId::OverdrawnMonthly
            ),
            daysInNegative: (int) $payload->findMetricAsInt(
                DecisionMetricId::DaysInNegative
            ),
            monthlyDiscretionarySpendingTotal: $payload->findMetricAsMoney(
                DecisionMetricId::MonthlyDiscretionarySpendingTotal
            ),
            monthlyExpensesSummaryLiving: $payload->findMetricAsMoney(
                DecisionMetricId::MonthlyExpensesSummaryLiving
            ),
            totalLivingExpensesMonthly: $payload->findMetricAsMoney(
                DecisionMetricId::TotalLivingExpensesMonthly
            ),
            saccLoansCountBy30DayPeriods: $payload->findMetricAsKeyValuePairs(
                DecisionMetricId::SACCLoansCountBy30DayPeriods
            ),
            numberOfNonSACCLoans: $payload->findMetricAsInt(
                DecisionMetricId::NumberOfNonSACCLoans
            ),
            numberOfBNPLProviders: $payload->findMetricAsInt(
                DecisionMetricId::NumberOfBNPLProviders
            ),
            centrelinkIrregularPaymentsMonthly: $payload->findMetricAsMoney(
                DecisionMetricId::CentrelinkIrregularPaymentsMonthly
            ),
            gamblingPercentageOfIncome: $payload->findMetricAsPercentage(
                DecisionMetricId::GamblingPercentageOfIncome
            ),
            countOfATMWithdrawals: $payload->findMetricAsInt(
                DecisionMetricId::CountOfATMWithdrawals
            ),
            centrelinkAsAPercentageOfTotalIncome: $payload->findMetricAsPercentage(
                DecisionMetricId::CentrelinkAsAPercentageOfTotalIncome
            ),
            numberOfDishonours: (int) $payload->findMetricAsInt(
                DecisionMetricId::NumberOfDishonours
            ),
            gamblingExpenditureMonthly: $payload->findMetricAsMoney(
                DecisionMetricId::GamblingExpenditureMonthly
            ),
            creditCardRepaymentsMonthly: $payload->findMetricAsMoney(
                DecisionMetricId::CreditCardRepaymentsMonthly
            ),
            debtCollectionConsolidationAndManagementMonthly: $payload->findMetricAsMoney(
                DecisionMetricId::DebtCollectionConsolidationAndManagementMonthly
            ),
        );
    }
}
