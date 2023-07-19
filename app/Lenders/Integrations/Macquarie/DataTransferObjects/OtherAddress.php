<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects;

use App\Lenders\Integrations\Macquarie\Enum\State;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Occupancy as NodifiOccupancy;
use App\Nodifi\Enum\Values\Country;
use Spatie\DataTransferObject\DataTransferObject;

final class OtherAddress extends DataTransferObject
{
    public string $address1;

    public string $address2;

    public string $address3;

    public YesNo $overseasAddressFlag;

    public string $postcode;

    public State $state;

    public int $yearsAtAddress;

    public int $monthsAtAddress;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'state' => State::from($parameters['state']),
            'overseasAddressFlag' => YesNo::from($parameters['overseasAddressFlag']),
        ]));
    }

    public static function fromOccupancy(NodifiOccupancy $occupancy): self
    {
        return new self([
            'address1' => $occupancy->address->addressLine1,
            'address2' => '',
            'address3' => $occupancy->address->suburb,
            'postcode' => $occupancy->address->postcode,
            'state' => State::fromNodifi($occupancy->address->state),
            'overseasAddressFlag' => Country::outsideAustralia($occupancy->address?->country) ? YesNo::yes() : YesNo::no(),
            'yearsAtAddress' => $occupancy->years ?: 0,
            'monthsAtAddress' => $occupancy->months ?: 0,
        ]);
    }

    public function toArray(): array
    {
        return [
            'address_1' => $this->address1,
            'address_2' => $this->address2,
            'address_3' => $this->address3,
            'postcode' => $this->postcode,
            'state' => $this->state,
            'overseas_address_flag' => $this->overseasAddressFlag,
            'years_at_address' => $this->yearsAtAddress,
            'months_at_address' => $this->monthsAtAddress,
        ];
    }
}
