<?php

declare(strict_types=1);

namespace App\ApplicationForms\Actions;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\Models\Application\Address;
use App\Models\Application\Business;

class SaveAddressForBusiness
{
    public function __invoke(
        Business $business,
        UpdateAddressData $addressData,
        ?Address $address = null,
    ): Address {
        $address = is_null($address)
            ? Address::create($addressData->toArray())
            : tap($address)->update($addressData->toArray());

        if (is_null($address->businesses->firstWhere('id', $business->id))) {
            $address->businesses()->save($business);
        }

        $address->application()->associate($business->application);

        return tap($address)->save();
    }
}
