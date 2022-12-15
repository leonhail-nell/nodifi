<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

use App\Nodifi\Lenders\Enum\Plenti\Frequency;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Expense extends FlexibleDataTransferObject
{
    public Money $amount;

    public Frequency $frequency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make(Arr::get($parameters, 'amount')),
            'frequency' => Frequency::from(Arr::get($parameters, 'frequency')),
        ]));
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'amount' => (string) $this->amount->toInteger(),
            'frequency' => (string) $this->frequency,
        ]);
    }
}
