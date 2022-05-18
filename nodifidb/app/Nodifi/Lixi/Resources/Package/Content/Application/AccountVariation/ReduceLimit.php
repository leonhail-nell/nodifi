<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Types\AmountInForeignCurrency;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ReduceLimit extends FlexibleDataTransferObject
{
    public ?YesNo $isNewLimitRequestedInForeignCurrency;

    /** @var float|int|null */
    public $limitReduction;

    /** @var float|int|null */
    public $newLimit;

    public ?AmountInForeignCurrency $newLimitRequestedInForeignCurrency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'isNewLimitRequestedInForeignCurrency' => YesNo::tryFrom(data_get($parameters, 'isNewLimitRequestedInForeignCurrency')),
        ]));
    }
}
