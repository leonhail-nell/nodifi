<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Types\AmountInForeignCurrency;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LimitIncrease extends FlexibleDataTransferObject
{
    use ParsesDates;

    /** @var float|int|null */
    public $increaseAmount;

    /** @var float|int|null */
    public $newLimit;

    public ?AmountInForeignCurrency $newLimitRequestedInForeignCurrency;

    public ?DateTimeImmutable $actionDate;

    public ?YesNo $isNewLimitRequestedInForeignCurrency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'actionDate' => $this->parseDate(data_get($parameters, 'actionDate')),
            'isNewLimitRequestedInForeignCurrency' => YesNo::tryFrom(data_get($parameters, 'isNewLimitRequestedInForeignCurrency')),
        ]));
    }
}
