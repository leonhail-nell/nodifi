<?php

namespace App\Nodifi\Lenders\DataTransferObjects\RunQuote;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Variables extends FlexibleDataTransferObject
{
    public float $monthlyAccountFee;

    public float $setupRiskFee;

    public float $ppsr;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'monthlyAccountFee' => (float) (data_get($parameters, 'monthlyAccountFee') ?: 0),
            'setupRiskFee' => (float) (data_get($parameters, 'setupRiskFee') ?: 0),
            'ppsr' => (float) (data_get($parameters, 'ppsr') ?: 0),
        ]);
    }

    public function toArray(): array
    {
        return [
            'monthly-account-fee' => $this->monthlyAccountFee,
            'setup-risk-fee' => $this->setupRiskFee,
            'ppsr' => $this->ppsr,
        ];
    }
}
