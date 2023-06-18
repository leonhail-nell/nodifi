<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;

final class Postal extends DataTransferObject
{
    public bool $sameAsCurrentAddress;

    public object $address;

    public static function fromModel(): self
    {
        return new self([
            'sameAsCurrentAddress' => true,
            'address' => (object) [],
        ]);
    }
}
