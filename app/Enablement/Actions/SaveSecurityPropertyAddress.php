<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\Models\Application\Address;
use App\Models\Application\Purchase;

final readonly class SaveSecurityPropertyAddress
{
    public function __invoke(Purchase $purchase, UpdateAddressData $addressData): void
    {
        if (blank(array_filter($addressData->toArray()))) {
            return;
        }

        $address = is_null($purchase->propertyAddress)
            ? Address::create($addressData->toArray())
            : tap($purchase->propertyAddress)->update($addressData->toArray());

        $purchase->propertyAddress()
            ->associate($address)
            ->save();

        $address->application()
            ->associate($purchase->refresh()->application)
            ->save();
    }
}
