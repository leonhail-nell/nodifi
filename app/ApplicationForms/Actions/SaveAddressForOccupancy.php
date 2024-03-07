<?php

declare(strict_types=1);

namespace App\ApplicationForms\Actions;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\Models\Application\Address;
use App\Models\Application\Occupancy;

class SaveAddressForOccupancy
{
    public function __invoke(Occupancy $occupancy, UpdateAddressData $data): Address
    {
        if (is_null($occupancy->address)) {
            $occupancy->address()->associate(Address::create($data->toArray()))->save();
        } else {
            $occupancy->address()->update($data->toArray());
        }

        $occupancy->address->application()->associate($occupancy->application)->save();

        return $occupancy->address;
    }
}
