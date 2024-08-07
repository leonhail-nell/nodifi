<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomeYearToDate;

use App\Nodifi\Lixi\Enum\CurrencyCode;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ForeignSourcedIncome extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $AUDAmount;

    public ?CurrencyCode $primaryForeignCurrency;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'primaryForeignCurrency' => CurrencyCode::tryFrom(data_get($parameters, 'primaryForeignCurrency')),
        ]));
    }
}
