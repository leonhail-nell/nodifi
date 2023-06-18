<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects;

use App\Lenders\Integrations\FinanceOne\Enum\State;
use App\Models\Application\Address as NodifiAddress;
use Spatie\DataTransferObject\DataTransferObject;

final class Address extends DataTransferObject
{
    public string $street;

    public string $suburb;

    public State $state;

    public string $postcode;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'state' => State::from($parameters['state']),
        ]));
    }

    public static function fromAddress(NodifiAddress $address): self
    {
        return new self([
            'street' => $address->addressLine1,
            'suburb' => $address->suburb,
            'state' => State::fromNodifi($address->state),
            'postcode' => $address->postcode,
        ]);
    }
}
