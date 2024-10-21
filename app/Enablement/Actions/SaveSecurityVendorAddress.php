<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\Models\Application\Address;
use App\Models\Application\Purchase;

class SaveSecurityVendorAddress
{
    public function __invoke(Purchase $purchase, UpdateAddressData $addressData): void
    {
        if (blank($addressData->toArray())) {
            return;
        }

        $address = is_null($purchase->address)
            ? Address::create($addressData->toArray())
            : tap($purchase->address)->update($addressData->toArray());

        $purchase->address()->associate($address)->save();
        $address->application()->associate($purchase->application)->save();
    }
}
