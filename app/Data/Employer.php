<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Application\Employment;
use App\Values\Abn;

class Employer extends Data
{
    public function __construct(
        public string $name,
        public PersonData $contact,
        public ?Abn $abn,
        public ?Address $address,
    ) {
    }

    public static function fromPaygEmployment(Employment $employment): self
    {
        return new static(
            name: $employment->employer_name ?: 'N/A',
            contact: PersonData::fromPaygEmployment($employment),
            abn: rescue(fn () => Abn::make($employment->abn)),
            address: Address::fromAddress($employment->address),
        );
    }

    public static function fromSelfEmployment(Employment $employment): self
    {
        return new static(
            name: $employment->business_name ?: 'N/A',
            contact: PersonData::fromSelfEmployment($employment),
            abn: rescue(fn () => Abn::make($employment->abn)),
            address: Address::fromAddress($employment->address),
        );
    }
}
