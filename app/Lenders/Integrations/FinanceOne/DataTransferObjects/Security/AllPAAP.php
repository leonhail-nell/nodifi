<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security;

use Spatie\DataTransferObject\DataTransferObject;

final class AllPAAP extends DataTransferObject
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
