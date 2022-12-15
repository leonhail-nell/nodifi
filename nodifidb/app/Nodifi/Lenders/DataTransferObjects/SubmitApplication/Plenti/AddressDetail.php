<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

use App\Models\Application\Occupancy;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\PlentiSubmitApplicationRequest;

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
