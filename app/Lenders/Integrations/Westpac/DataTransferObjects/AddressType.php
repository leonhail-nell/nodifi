<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Address;
use App\Models\Application\Income;
use App\Models\Application\Occupancy;
use App\Nodifi\ModelStore;
use Illuminate\Support\Str;
use League\ISO3166\ISO3166;

final class AddressType extends DataTransferObject
{
    public ?Enum\Address\AddressPurposeType $addressPurposeType;

    public ?Enum\Address\ResidentialStatus $residentialStatus;

    public ?Enum\Address\BusinessPremisesStatus $businessPremisesStatus;

    public ?StdAddressType $stdAddress;

    public ?PoBoxAddressType $poBoxAddress;

    public ?DxBoxAddressType $dxBoxAddress;

    public ?NonStdAddressType $nonStdAddress;

    public ?string $townCity;

    public ?Enum\State $state;

    public ?string $postcode;

    public ?Enum\Country $country;

    public ?string $housingStatus;

    public ?StartAndEndDatesType $startAndEndDates;

    public ?DurationType $duration;

    public ?YesNo $preferredContactMethod;

    public static function fromAddress(
        Address $address,
        ?Enum\Address\AddressPurposeType $addressPurpose = null,
        ?Enum\Address\ResidentialStatus $residentialStatus = null,
        ?StartAndEndDatesType $startAndEndDates = null,
        ?string $uniqueId = null
    ): static {
        return new self([
            'UniqueID' => $uniqueId ?: ModelStore::remember($address),
            'addressPurposeType' => $address->lender?->westpac->addressType ?: $addressPurpose,
            'residentialStatus' => $residentialStatus,
            'businessPremisesStatus' => $address->lender?->westpac->businessPremisesStatus,
            'nonStdAddress' => NonStdAddressType::fromAddress($address),
            'townCity' => $address->suburb,
            'state' => Enum\State::fromNodifi($address->state),
            'postcode' => $address->postcode,
            'country' => Enum\Country::tryFrom(
                Str::of($address->country)->toCountryCode(ISO3166::KEY_ALPHA2)->toString(),
            ) ?: Enum\Country::AU,
            'startAndEndDates' => $startAndEndDates,
        ]);
    }

    public static function fromIncome(Income $income): ?static
    {
        if (! $income->address) {
            return null;
        }

        return static::fromAddress(
            address: $income->address,
            uniqueId: Str::ulid()->toBase58(),
        );
    }

    public static function fromOccupancy(Occupancy $occupancy): ?static
    {
        if (! $occupancy->address) {
            return null;
        }

        return static::fromAddress(
            address: $occupancy->address,
            addressPurpose: $occupancy->address->lender->westpac->addressType ?: Enum\Address\AddressPurposeType::Residential,
            residentialStatus: Enum\Address\ResidentialStatus::fromNodifi($occupancy->residential_situation),
            startAndEndDates: StartAndEndDatesType::fromOccupancy($occupancy),
            uniqueId: Str::ulid()->toBase58(),
        );
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray(), except: [
            'StartAndEndDates',
        ]));
    }
}
