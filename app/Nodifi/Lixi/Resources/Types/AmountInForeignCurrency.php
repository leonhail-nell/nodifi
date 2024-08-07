<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\CurrencyCode;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class AmountInForeignCurrency extends LixiDataTransferObject
{
    use ParsesDates;

    /** @var float|int|null */
    public $amount;

    public ?CurrencyCode $currencyCode;

    public ?CarbonInterface $exchangeDateTime;

    /** @var float|int|null */
    public $exchangeRate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'currencyCode' => CurrencyCode::tryFrom(data_get($parameters, 'currencyCode')),
            'exchangeDateTime' => $this->parseDate(data_get($parameters, 'exchangeDateTime')),
        ]));
    }
}
