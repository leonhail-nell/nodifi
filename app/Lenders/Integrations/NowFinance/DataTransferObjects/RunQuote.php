<?php

namespace App\Lenders\Integrations\NowFinance\DataTransferObjects;

use App\Lenders\DataTransferObjects\RunQuoteResponse;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\NormalisePaymentFrequency;

class RunQuote extends RunQuoteResponse
{
    public ?string $name = 'Now Finance';

    public ?string $logoClass = 'lender-logo-now-finance';

    public function __construct(array $parameters = [])
    {
        $monthlyPayment = (float) NormalisePaymentFrequency::make(
            Frequency::from(data_get($parameters, 'data.repayment_frequency')),
            data_get($parameters, 'data.repayment_amount'),
        )->toMonthly();

        parent::__construct([
            'quotable' => true,
            'actualPayment' => [
                'customerRate' => (float) data_get($parameters, 'data.interest_rate'),
                'termInMonths' => data_get($parameters, 'data.loan_term'),
                'monthlyPayment' => $monthlyPayment,
                'brokerFee' => (float) (data_get($parameters, 'data.origination_fee') ?: data_get($parameters, 'origination_fee')),
                'naf' => (float) data_get($parameters, 'data.total_amount_inc_fees'),
                'comparisonRate' => (float) data_get($parameters, 'data.comparison_rate'),
            ],
            'variables' => [
                'monthlyAccountFee' => (float) data_get($parameters, 'data.debit_fee'),
                'setupRiskFee' => (float) data_get($parameters, 'data.application_fee'),
            ],
        ]);
    }
}
