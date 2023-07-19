<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer;

use App\Http\Helpers\DataHelpers;
use App\Models\Application\Purchase;
use Spatie\DataTransferObject\DataTransferObject;

final class Suppliers extends DataTransferObject
{
    public string $supplierName;

    public string $supplierContactName;

    // public Address $supplierAddress;

    public static function fromPurchase(Purchase $purchase): self
    {
        return new self([
            'supplierName' => $purchase->vendor_name,
            'supplierContactName' => $purchase->vendor_phone,
            // 'supplierAddress' => '',
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_merge(array_of_strings(parent::toArray())), 'snake');
    }
}
