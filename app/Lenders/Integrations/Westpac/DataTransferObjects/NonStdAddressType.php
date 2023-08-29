<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Address;

final class NonStdAddressType extends DataTransferObject
{
    public ?string $nonStdAddressDetail;

    public static function fromAddress(Address $address): self
    {
        return new self([
            'nonStdAddressDetail' => $address->address_line1,
        ]);
    }
}
