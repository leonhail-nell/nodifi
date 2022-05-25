<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use DateTimeImmutable;
use Carbon\CarbonImmutable;

class BalanceIncrease extends LixiDataTransferObject
{
    use ParsesDates;

    public ?CarbonImmutable $actionDate;

    /** @var float|int|null */
    public $increaseAmount;

    /** @var float|int|null */
    public $newBalance;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'actionDate' => $this->parseDate(data_get($parameters, 'actionDate')),
        ]));
    }
}
