<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Applicant\Addresses;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Applicant\Address;

final class PreviousAddress extends Address
{
    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'timeAtAddressInMonths',
        ]);
    }
}
