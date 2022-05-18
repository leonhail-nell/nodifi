<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\CurrencyCode;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AmountInForeignCurrency extends FlexibleDataTransferObject
{
    use ParsesDates;

    /** @var float|int|null */
    public $exchangeRate;

    /** @var float|int|null */
    public $amount;

    public ?CurrencyCode $currencyCode;

    public ?DateTimeImmutable $exchangeDateTime;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'currencyCode' => CurrencyCode::tryFrom(data_get($parameters, 'currencyCode')),
            'exchangeDateTime' => $this->parseDate(data_get($parameters, 'exchangeDateTime')),
        ]));
    }
}
