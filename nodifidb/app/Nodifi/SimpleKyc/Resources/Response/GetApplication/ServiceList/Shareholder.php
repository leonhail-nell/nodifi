<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Shareholder extends FlexibleDataTransferObject
{
    public Member $Member;

    public string $ClassCode;

    public float $SharesHeld;

    public bool $IsBeneficiallyHeld;

    public bool $IsPaid;

    public string $DocumentNum;

    public function __construct(array $parameters)
    {
        $parameters['SharesHeld'] = (float) data_get($parameters, 'SharesHeld');
        $paramteers['IsBeneficiallyHeld'] = data_get($parameters, 'IsBeneficiallyHeld') === 'true';
        $paramteers['IsPaid'] = data_get($parameters, 'IsPaid')                         === 'true';

        parent::__construct($parameters);
    }
}
