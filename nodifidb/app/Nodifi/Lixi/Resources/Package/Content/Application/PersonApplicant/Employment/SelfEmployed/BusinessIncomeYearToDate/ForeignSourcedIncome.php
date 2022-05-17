<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomeYearToDate;

use App\Nodifi\Lixi\Enum\CurrencyCode;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ForeignSourcedIncome extends FlexibleDataTransferObject
{
    public ?CurrencyCode $primaryForeignCurrency;

    public ?float $AUDAmount;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'primaryForeignCurrency' => CurrencyCode::tryFrom(data_get($parameters, 'primaryForeignCurrency')),
        ]));
    }
}
