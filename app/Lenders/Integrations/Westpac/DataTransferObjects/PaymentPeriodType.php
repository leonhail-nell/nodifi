<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Loan;

final class PaymentPeriodType extends DataTransferObject
{
    public ?Enum\PaymentPeriod\PeriodUnit $periodUnit;

    public ?string $structuredPayments;

    public ?string $paymentType;

    public ?YesNo $paymentInAdvance;

    public ?Enum\PaymentPeriod\RepaymentIn $repaymentIn;

    public ?YesNo $includeNormalPayment;

    public ?YesNo $includeStructuredPayment;

    public static function fromLoan(Loan $loan): self
    {
        return new self([
            'periodUnit' => Enum\PaymentPeriod\PeriodUnit::fromNodifi(
                $loan->lender_submission_fields->paymentFrequency,
            ),
            'repaymentIn' => $repayment = ($loan->lender?->westpac->repaymentIn ?: Enum\PaymentPeriod\RepaymentIn::fromNodifi(
                $loan->lender_submission_fields->paymentTerms
            )),
            'paymentInAdvance' => YesNo::fromBooleanValue($repayment === Enum\PaymentPeriod\RepaymentIn::Advance),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
