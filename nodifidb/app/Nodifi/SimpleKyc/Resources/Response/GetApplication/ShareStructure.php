<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ShareStructure extends FlexibleDataTransferObject
{
    public string $shareClass;

    public string $numShares;

    public float $totalShareValue;

    public bool $isBeneficiallyHeld;

    public int $totalShares;

    public float $shareValue;

    public bool $extensive;

    public bool $isPaid;

    public string $documentNum;

    public function __construct(array $parameters)
    {
        $parameters['totalShareValue'] = (float) data_get($parameters, 'totalShareValue');
        $parameters['shareValue'] = (float) data_get($parameters, 'shareValue');

        parent::__construct($parameters);
    }
}
