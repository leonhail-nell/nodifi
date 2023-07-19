<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Quote;

use App\Http\Helpers\DataHelpers;
use App\Models\Application\Purchase;
use Spatie\DataTransferObject\DataTransferObject;

final class Asset extends DataTransferObject
{
    public int $yearOfManufacture;

    public ?string $nvic;

    public ?int $odometerReading;

    public static function fromPurchase(Purchase $purchase): self
    {
        return new self([
            'yearOfManufacture' => $purchase->year_of_manufacture,
            'nvic' => $purchase->nvic,
            'odometerReading' => $purchase->odometer,
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(parent::toArray(), 'snake');
    }
}
