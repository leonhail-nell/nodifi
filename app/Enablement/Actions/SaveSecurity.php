<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\Enablement\Data\SaveSecurityData;
use App\Models\Application\Address;
use App\Models\Application\Purchase;
use Illuminate\Support\Arr;

class SaveSecurity
{
    public function __invoke(
        SaveSecurityData $securityData,
        UpdateAddressData $addressData,
        ?Purchase $purchase = null,
    ): ?Purchase {
        $purchase = is_null($purchase)
            ? Purchase::create($securityData->toArray())
            : tap($purchase)->update(Arr::except($securityData->toArray(), 'kind_id'));

        if (blank($addressData->toArray())) {
            return $purchase->fresh();
        }

        $address = $purchase->address;
        $address = is_null($address)
            ? Address::create($addressData->toArray())
            : tap($address)->update($addressData->toArray());

        $purchase->address()->associate($address)->save();
        $address->application()->associate($purchase->application)->save();

        return $purchase->fresh();
    }
}
