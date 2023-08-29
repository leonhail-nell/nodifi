<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Loan;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class PaymentSummaryType extends DataTransferObject
{
    public ?Money $amount;

    public ?int $numberOfPayments;

    public ?Enum\PaymentPeriod\PeriodUnit $periodUnit;

    public ?Money $disclosedFeesExclGST;

    public ?Money $disclosedFees;

    public ?CarbonInterface $startDate;

    public ?CarbonInterface $endDate;

    public ?Money $periodPaymentGST;

    public static function fromLoan(Loan $loan): self
    {
        return new self([
            'amount' => $loan->lender_submission_fields->monthlyPayments,
            'periodUnit' => Enum\PaymentPeriod\PeriodUnit::Monthly,
            'numberOfPayments' => $loan->lender_submission_fields->termMonths,
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
