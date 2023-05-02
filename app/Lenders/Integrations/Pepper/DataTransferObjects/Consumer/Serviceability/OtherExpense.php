<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability;

use App\Lenders\Integrations\Pepper\Enum\Consumer\OtherExpenseType;

final class OtherExpense extends Expense
{
    public OtherExpenseType $type;

    public ?string $description;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => OtherExpenseType::from($parameters['type']),
        ]));
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'amount',
        ]);
    }
}
