<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Models\Application\Loan;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class SummaryType extends DataTransferObject
{
    public ?Money $adValoremStampDuty;

    public ?Money $totalAmountFinanced;

    public ?Money $totalGST;

    public ?Money $totalResidual;

    public ?float $totalResidualPercent;

    public ?Money $totalInterest;

    public ?Money $totalPayments;

    public ?Money $totalLuxuryCarTax;

    public ?Money $totalInputTaxCredit;

    public ?PaymentsSummaryType $paymentsSummary;

    public ?Money $totalPurchasePrice;

    public ?Money $totalPurchasePriceExcGST;

    public ?Money $totalGSTOnGoods;

    public ?Money $totalGSTOnFeesFinanced;

    public ?Money $totalFeesFinancedExclGST;

    public ?Money $totalGSTAgreement;

    public ?Money $totalNetTradeIn;

    public ?Money $totalDeposit;

    public ?Money $totalOnRoadCosts;

    public ?Money $totalNonClaimableGST;

    public ?Money $totalGSTResidual;

    public ?CarbonInterface $endDateResidual;

    public ?Money $totalEstablishmentFeesNonGST;

    public ?Money $totalFeeRegistSecurityNonGST;

    public ?Money $totalFeeNonGST;

    public ?Money $totalCostOfGoods;

    public ?Money $totalCostOfGoodsCHP;

    public ?Money $totalAmountPayable;

    public ?Money $initialInstalment;

    public ?Money $monthlyInstalment;

    public ?Money $maxNonCancellableExposure;

    public ?Money $maxCancellableExposure;

    public ?Money $totalSecuredAmount;

    public ?Money $totalUnsecuredAmount;

    public ?Money $initialInstallmentCancellable;

    public ?Money $initialInstallmentNonCancellable;

    public ?Money $monthlyInstallmentCancellable;

    public ?Money $monthlyInstallmentNonCancellable;

    public ?YesNo $tradeFinanceRequired;

    public ?YesNo $progressPaymentRequired;

    public ?YesNo $goodsToBeSubleased;

    public ?StructuredPaymentSchedulesType $structuredPaymentSchedules;

    public ?StructuredPaymentSchedulesInputValuesType $structuredPaymentSchedulesInputValues;

    public ?StructuredPaymentSchedulesSummaryType $structuredPaymentSchedulesSummary;

    public ?Money $totalAmountFinancedAdjusted;

    public ?YesNo $paymentScheduleGenerated;

    public ?int $structuredPaymentsWarningMessageDisplay;

    public ?YesNo $structuredPaymentsRequireRegenerate;

    public static function fromLoan(Loan $loan): self
    {
        return new self([
            'totalAmountFinanced' => $loan->lender_submission_fields->requiredLoanAmount,
            'totalCostOfGoods' => $totalPurchasePrice = Money::make($loan->application->purchases->sum('purchase_price')),
            'totalAmountPayable' => $loan->lender_submission_fields->requiredLoanAmount,
            'totalDeposit' => Money::make($loan->application->purchases->sum('cash_deposit')),
            'totalNetTradeIn' => Money::make($loan->application->purchases->sum('trade_in_amount')),
            'paymentsSummary' => PaymentsSummaryType::fromLoan($loan),
            'totalPurchasePrice' => $totalPurchasePrice,
            'totalPurchasePriceExcGST' => $totalPurchasePrice->dividedBy('1.1'),
            'totalGST' => $totalPurchasePrice->dividedBy('11'),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
