<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects;

use Spatie\DataTransferObject\DataTransferObject;

final class Insurances extends DataTransferObject
{
    public static function fromModel(): self
    {
        return new self([]);
    }

    public function toArray(): array
    {
        return [];
    }
}
