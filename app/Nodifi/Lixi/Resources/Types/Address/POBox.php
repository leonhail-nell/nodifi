<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types\Address;

use App\Nodifi\Lixi\Enum\PoBoxType;

class POBox extends AddressDetails
{
    public ?string $exchange;

    public ?string $number;

    public ?PoBoxType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => PoBoxType::tryFrom(data_get($parameters, 'type')),
        ]));
    }

    public function toNodifi(): array
    {
        return [
            'street_number' => null,
            'street_name' => trim(vsprintf('%s%s%s', [
                ! blank($this->type) ? $this->type->toNodifi() : null,
                $this->number,
                $this->exchange,
            ])),
            'street_type' => null,
        ];
    }

    public function isValid(): bool
    {
        return false;
    }
}
