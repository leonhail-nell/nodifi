<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\AmountInForeignCurrency;

class ReduceLimit extends LixiDataTransferObject
{
    public ?YesNo $isNewLimitRequestedInForeignCurrency;

    /** @var float|int|null */
    public $limitReduction;

    /** @var float|int|null */
    public $newLimit;

    public ?AmountInForeignCurrency $newLimitRequestedInForeignCurrency;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'isNewLimitRequestedInForeignCurrency' => YesNo::tryFrom(data_get($parameters, 'isNewLimitRequestedInForeignCurrency')),
        ]));
    }
}
