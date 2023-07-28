<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Models\Application\Business;
use App\Models\Application\Income;

class Addresses extends DataTransferObject
{
    public Address $tradingAddress;

    public static function fromBusiness(Business $business): ?self
    {
        if ($business->addresses->isEmpty()) {
            return null;
        }

        return new static([
            'tradingAddress' => Address::fromAddress($business->addresses->first()),
        ]);
    }

    public static function fromIncome(Income $income): ?self
    {
        if (is_null($income->address)) {
            return null;
        }

        return new static([
            'tradingAddress' => Address::fromAddress($income->address),
        ]);
    }
}
