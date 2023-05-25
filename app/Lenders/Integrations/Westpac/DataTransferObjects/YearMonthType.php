<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class YearMonthType extends DataTransferObject
{
    public string $UniqueID;

    public ?int $years;

    public ?int $months;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
