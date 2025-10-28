<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer;

use App\Enablement\Support\LoanDetails;
use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\EstablishmentFeeOccurrence;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Lenders\Integrations\Pepper\Enum\PaymentMode;
use App\Models\Application\Application;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

final class FinancialDetails extends DataTransferObject
{
    public PaymentMode $paymentMode;

    public float $interestRate;

    public string $loanTermInMonths;

    public Frequency $paymentFrequency;

    public float $originationFee;

    public float $establishmentFee;

    public EstablishmentFeeOccurrence $establishmentFeeOccurrence;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'paymentMode' => PaymentMode::from($parameters['paymentMode']),
            'interestRate' => (float) $parameters['interestRate'],
            'paymentFrequency' => Frequency::from($parameters['paymentFrequency']),
            'originationFee' => (float) $parameters['originationFee'],
            'establishmentFee' => (float) $parameters['establishmentFee'],
            'establishmentFeeOccurrence' => EstablishmentFeeOccurrence::from($parameters['establishmentFeeOccurrence']),
        ]));
    }

    public static function fromModel(Application $application): self
    {
        $details = LoanDetails::fromApplication($application);

        return new self([
            'paymentMode' => PaymentMode::fromNodifi($details->paymentTerms),
            'interestRate' => BigDecimal::of($details->loanRate)
                ->toScale(2, RoundingMode::HALF_UP)
                ->toFloat(),
            'loanTermInMonths' => (string) $details->paymentTermInMonths(),
            'paymentFrequency' => Frequency::monthly(),
            'originationFee' => $details->originationFee->toDecimal(),
            'establishmentFee' => $details->establishmentFee->toDecimal(),
            'establishmentFeeOccurrence' => $details->establishmentFeeFinanced
                ? EstablishmentFeeOccurrence::financed()
                : EstablishmentFeeOccurrence::upfront(),
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'interestRate',
            'originationFee',
            'establishmentFee',
        ]);
    }
}
