<?php

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Responses;

use App\Lenders\DataTransferObjects\RunQuoteResponse;

class RunQuote extends RunQuoteResponse
{
    public ?string $name = 'Money Place';

    public ?string $logoClass = 'lender-logo-moneyplace';

    public function __construct(array $parameters = [])
    {
        parent::__construct([
            'quotable' => true,
            'actualPayment' => [
                'customerRate' => (float) data_get($parameters, 'result.rate'),
                'termInMonths' => $this->yearsToMonths(data_get($parameters, 'result.term')),
                'monthlyPayment' => data_get($parameters, 'result.repayment_monthly'),
                'bankFee' => (float) data_get($parameters, 'result.application_fee'),
                'brokerFee' => (float) data_get($parameters, 'result.broker_fee'),
                'naf' => (float) data_get($parameters, 'result.funded_amount'),
                'comparisonRate' => (float) data_get($parameters, 'result.comparison_rate'),
            ],
            'variables' => [
                'monthlyAccountFee' => (float) data_get($parameters, 'data.debit_fee'),
                'setupRiskFee' => (float) data_get($parameters, 'data.application_fee'),
            ],
        ]);
    }
}
