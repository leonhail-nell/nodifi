<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Loan;
use App\Nodifi\Money\Money;

final class InterestRateType extends DataTransferObject
{
    public ?string $backSolving;

    public ?float $customerRate;

    public ?float $transferPrice;

    public ?string $rateType;

    public ?float $rate;

    public ?float $lenderRate;

    public ?YesNo $brokerageInputPattern;

    public ?float $brokerageFeeRate;

    public ?string $brokerageFeeAuthority;

    public ?Money $brokerageFeeAmount;

    public ?Money $brokerageFeeNetGST;

    public ?Enum\PaymentPeriod\PeriodUnit $periodUnit;

    public ?float $margin;

    public ?float $shading;

    public ?string $shadingAuthority;

    public ?string $calculateRateSelector;

    public ?float $flatRate;

    public ?float $effectiveRate;

    public ?float $adjustedMargin;

    public ?float $westpacAdjustedMargin;

    public ?float $costOfFund;

    public ?float $westpacEffectiveRate;

    public static function fromLoan(Loan $loan): self
    {
        return new self([
            // This is set as "Input Brokerage As" in DriveOnline. Yes is Amount, No is Percentage
            'brokerageInputPattern' => YesNo::Yes,
            'lenderRate' => (float) $loan->actual_base_rate,
            'brokerageFeeAmount' => ($brokerageFee = Money::make($loan->actual_broker_commission_inc_gst))->dividedBy('1.1'),
            'brokerageFeeNetGST' => $brokerageFee->dividedBy('11'),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
