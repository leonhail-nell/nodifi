<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Address as BaseAddress;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Address as AddressModel;
use Illuminate\Support\Str;

class Address extends BaseAddress
{
    public bool $postalAddressSameAsTrading = true;

    public bool $registeredAddressSameAsTrading = true;

    public static function fromAddress(AddressModel $address): static
    {
        return new static([
            'addressId' => Str::ulid()->toBase58(),
            'addressLine1' => $address->address_line1,
            'countryCode' => $address->country,
            'postcode' => $address->postcode,
            'state' => State::fromNodifi($address->state),
            'suburb' => $address->suburb,
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'postalAddressSameAsTrading',
            'registeredAddressSameAsTrading',
        ]);
    }
}
