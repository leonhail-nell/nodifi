<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects;

use Spatie\DataTransferObject\DataTransferObject;

final class AdditionalInformation extends DataTransferObject
{
    public string $notes;

    public static function fromModel(): self
    {
        return new self([
            'notes' => '0',
        ]);
    }
}
