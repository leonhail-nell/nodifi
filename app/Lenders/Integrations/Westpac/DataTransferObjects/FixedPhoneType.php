<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use Brick\PhoneNumber\PhoneNumber;
use Illuminate\Support\Str;

final class FixedPhoneType extends DataTransferObject
{
    public ?string $countryCode;

    public ?string $areaCode;

    public ?string $phoneNumber;

    public ?YesNo $preferredContactMethod;

    public static function fromPhone(string $phone): self
    {
        $phone = PhoneNumber::parse($phone, 'AU');

        return new self([
            'countryCode' => $phone->getCountryCode(),
            'areaCode' => Str::of($phone->getGeographicalAreaCode())
                ->padLeft(2, '0')
                ->toString(),
            'phoneNumber' => Str::of($phone->getNationalNumber())
                ->replaceFirst($phone->getGeographicalAreaCode(), '')
                ->toString(),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
