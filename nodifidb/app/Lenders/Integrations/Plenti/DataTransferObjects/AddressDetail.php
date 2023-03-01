<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use App\Lenders\Integrations\Plenti\Requests\PlentiSubmitApplicationRequest;
use App\Models\Application\Occupancy;

class AddressDetail extends PlentiSubmitApplicationRequest
{
    public ?Address $previousAddress;

    public ?Address $residentialAddress;

    public static function fromModel(Occupancy $currentOccupancy, ?Occupancy $previousOccupancy): self
    {
        return new static([
            'previousAddress' => Address::fromModel($previousOccupancy),
            'residentialAddress' => Address::fromModel($currentOccupancy),
        ]);
    }
}
