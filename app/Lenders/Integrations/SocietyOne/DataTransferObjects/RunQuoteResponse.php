<?php

namespace App\Lenders\Integrations\SocietyOne\DataTransferObjects;

use App\Lenders\DataTransferObjects\RunQuoteResponse as BaseRunQuoteResponse;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\ComparisonRate;
use App\Nodifi\Support\NormalisePaymentFrequency;

class RunQuoteResponse extends BaseRunQuoteResponse
{
    public ?string $name = 'Society One';

    public ?string $logoClass = 'lender-logo-society';

    public function __construct(array $parameters = [])
    {
        $estimate = $this->getUnsecuredEstimate($parameters);

        if (blank($estimate)) {
            parent::__construct();

            return;
        }

        $loanTerm = $this->yearsToMonths(data_get($parameters, 'rateRequest.term'));
        $naf = Money::make(data_get($estimate, 'totalLoanAmount'));
        $monthlyPayment = Money::make(NormalisePaymentFrequency::make(
            Frequency::from(data_get($parameters, 'rateRequest.repaymentFrequency')),
            data_get($estimate, 'repaymentAmount'),
        )->toMonthly());

        parent::__construct([
            'quotable' => true,
            'actualPayment' => [
                'customerRate' => (float) data_get($estimate, 'interestRate'),
                'termInMonths' => $loanTerm,
                'monthlyPayment' => $monthlyPayment->toFloat(),
                'brokerFee' => (float) data_get($parameters, 'rateRequest.brokerServiceFee'),
                'naf' => $naf->toFloat(),
                'comparisonRate' => ComparisonRate::make($loanTerm, $monthlyPayment, $naf, 0)->toFloat(),
                'bankFees' => (float) data_get($estimate, 'establishmentFee'),
            ],
        ]);
    }

    protected function getUnsecuredEstimate(array $parameters): array
    {
        return collect(data_get($parameters, 'rateEstimates') ?: [])->firstWhere('loanType', 'Unsecured') ?: [];
    }
}
