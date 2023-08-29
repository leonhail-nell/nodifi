<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use Brick\PhoneNumber\PhoneNumber;

final class MobilePhoneType extends DataTransferObject
{
    public ?string $countryCode;

    public ?string $phoneNumber;

    public ?YesNo $preferredContactMethod;

    public static function fromPhone(string $phone): self
    {
        $phone = PhoneNumber::parse($phone, 'AU');

        return new self([
            'countryCode' => $phone->getCountryCode(),
            'phoneNumber' => $phone->getNationalNumber(),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(parent::toArray());
    }
}
