<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckRateEstimate;

use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class Fees extends FlexibleDataTransferObject
{
    public Money $brokerFee;

    public Money $establishmentFee;

    public Money $ppsrFee;

    public Money $privateSaleFee;

    public Money $totalEstablishmentFee;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'brokerFee' => Money::make($parameters['brokerFee'] ?? null),
            'establishmentFee' => Money::make($parameters['establishmentFee'] ?? null),
            'ppsrFee' => Money::make($parameters['ppsrFee'] ?? null),
            'privateSaleFee' => Money::make($parameters['privateSaleFee'] ?? null),
            'totalEstablishmentFee' => Money::make($parameters['totalEstablishmentFee'] ?? null),
        ]));
    }
}
