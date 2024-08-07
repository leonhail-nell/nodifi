<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class BalanceIncrease extends LixiDataTransferObject
{
    use ParsesDates;

    public ?CarbonInterface $actionDate;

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
