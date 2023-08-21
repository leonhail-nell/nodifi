<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\Addresses;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\Address;

final class PreviousAddress extends Address
{
    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'timeAtAddressInMonths',
        ]);
    }
}
