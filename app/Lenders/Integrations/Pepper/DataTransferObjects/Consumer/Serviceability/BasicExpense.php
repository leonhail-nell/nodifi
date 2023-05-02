<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability;

use App\Lenders\Integrations\Pepper\Enum\Consumer\BasicExpenseType;

final class BasicExpense extends Expense
{
    public BasicExpenseType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => BasicExpenseType::from($parameters['type']),
        ]));
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'type' => (string) $this->type,
        ]);
    }
}
