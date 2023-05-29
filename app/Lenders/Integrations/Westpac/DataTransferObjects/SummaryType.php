<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class SummaryType extends DataTransferObject
{
    public string $UniqueID;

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

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
