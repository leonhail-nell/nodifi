<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Loan;
use App\Nodifi\Money\Money;

final class PaymentsSummaryType extends DataTransferObject
{
    public ?Money $periodPayment;

    public ?Money $periodPaymentGST;

    public ?Money $periodPaymentExclGST;

    public ?Money $periodPaymentFeesExclGST;

    public ?Money $periodPaymentFees;

    public ?int $numberOfPayments;

    public ?PaymentSummaryType $firstPaymentSummary;

    public ?PaymentSummaryType $lastPaymentSummary;

    public ?PaymentSummaryType $regularPaymentSummary;

    public ?StructuredPaymentsSummaryType $structuredPaymentsSummary;

    public static function fromLoan(Loan $loan): self
    {
        return new self([
            'periodPayment' => $loan->lender_submission_fields->monthlyPayments,
            'numberOfPayments' => $loan->lender_submission_fields->termMonths,
            'periodPaymentExclGST' => $loan->lender_submission_fields->monthlyPayments,
            'structuredPaymentsSummary' => StructuredPaymentsSummaryType::fromLoan($loan),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
