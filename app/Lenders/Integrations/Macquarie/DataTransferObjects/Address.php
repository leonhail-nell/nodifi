<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects;

use App\Lenders\Integrations\Macquarie\Enum\State;
use App\Models\Application\Address as NodifiAddress;
use Spatie\DataTransferObject\DataTransferObject;

final class Address extends DataTransferObject
{
    public string $address1;

    public string $address2;

    public string $address3;

    public string $postcode;

    public State $state;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'state' => State::from($parameters['state']),
        ]));
    }

    public static function fromAddress(NodifiAddress $address): self
    {
        return new self([
            'address1' => $address->addressLine1,
            'address2' => '',
            'address3' => $address->suburb,
            'postcode' => $address->postcode,
            'state' => State::fromNodifi($address->state),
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
        ];
    }
}
