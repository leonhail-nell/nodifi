<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Addresses;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Address;

final class PreviousAddress extends Address
{
    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'timeAtAddressInMonths',
        ]);
    }
}
