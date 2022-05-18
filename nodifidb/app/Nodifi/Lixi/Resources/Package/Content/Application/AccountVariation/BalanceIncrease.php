<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BalanceIncrease extends FlexibleDataTransferObject
{
    use ParsesDates;

    /** @var float|int|null */
    public $increaseAmount;

    /** @var float|int|null */
    public $newBalance;

    public ?DateTimeImmutable $actionDate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'actionDate' => $this->parseDate(data_get($parameters, 'actionDate')),
        ]));
    }
}
