<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\EstablishmentFeeOccurrence;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Lenders\Integrations\Pepper\Enum\PaymentMode;
use App\Models\Application\Loan;
use App\Nodifi\Money\Money;

class FinancialDetails extends DataTransferObject
{
    public Money $brokerage;

    public int $loanTermInMonths;

    public Money $establishmentFee;

    public Frequency $paymentFrequency;

    public EstablishmentFeeOccurrence $establishmentFeeOccurrence;

    public Money $originationFee;

    public PaymentMode $paymentMode;

    public float $interestRate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'brokerage' => Money::make($parameters['brokerage'] ?? 0),
            'loanTermInMonths' => $parameters['loanTermInMonths'],
            'establishmentFee' => Money::make($parameters['establishmentFee'] ?? 0),
            'paymentFrequency' => Frequency::monthly(),
            'establishmentFeeOccurrence' => $parameters['establishmentFeeOccurrence'],
            'originationFee' => Money::make($parameters['originationFee'] ?? 0),
            'paymentMode' => PaymentMode::arrears(),
            'interestRate' => (float) $parameters['interestRate'],
        ]));
    }

    public static function fromLoan(Loan $loan): static
    {
        return new static([
            'loanTermInMonths' => $loan->lender_submission_fields->termMonths,
            'originationFee' => $loan->lender_submission_fields->brokerFee,
            'establishmentFee' => $loan->lender_submission_fields->establishmentFee,
            'establishmentFeeOccurrence' => $loan->lender_submission_fields->establishmentFeeFinanced
                ? EstablishmentFeeOccurrence::financed()
                : EstablishmentFeeOccurrence::upfront(),
            'interestRate' => $loan->lender_submission_fields->interestRate,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'interestRate',
        ]), [
            'brokerage' => $this->brokerage->toFloat(),
            'establishmentFee' => $this->establishmentFee->toFloat(),
            'originationFee' => $this->originationFee->toFloat(),
        ]);
    }
}
