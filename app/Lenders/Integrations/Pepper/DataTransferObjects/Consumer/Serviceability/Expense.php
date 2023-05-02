<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Nodifi\Money\Money;

abstract class Expense extends DataTransferObject
{
    public Money $amount;

    public Frequency $frequency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make($parameters['amount']),
            'frequency' => Frequency::from($parameters['frequency']),
        ]));
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), only: [
            'frequency',
        ]), [
            'amount' => $this->amount->toFloat(),
        ]);
    }
}
