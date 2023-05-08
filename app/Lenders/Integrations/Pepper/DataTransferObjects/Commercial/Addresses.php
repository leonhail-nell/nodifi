<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Models\Application\Business;

class Addresses extends DataTransferObject
{
    public ?Address $registeredAddress;

    public Address $tradingAddress;

    public static function fromBusiness(Business $business): ?self
    {
        if (! $business->addresses) {
            return null;
        }

        return new static([
            'tradingAddress' => Address::fromAddress($business->addresses->first()),
        ]);
    }
}
