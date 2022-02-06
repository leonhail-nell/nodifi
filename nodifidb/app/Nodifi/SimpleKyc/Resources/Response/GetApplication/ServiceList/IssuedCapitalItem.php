<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class IssuedCapitalItem extends FlexibleDataTransferObject
{
    public ?string $DocumentNum;

    public string $ClassCode;

    public string $ClassTitle;

    public int $SharesIssued;

    public int $TotalPaidOnShares;

    public int $TotalAmountDue;

    public function __construct(array $parameters)
    {
        $parameters['SharesIssued'] = (int) data_get($parameters, 'SharesIssued');
        $parameters['TotalPaidOnShares'] = (int) data_get($parameters, 'TotalPaidOnShares');
        $parameters['TotalAmountDue'] = (int) data_get($parameters, 'TotalAmountDue');

        parent::__construct($parameters);
    }
}
