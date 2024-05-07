<?php

declare(strict_types=1);

namespace App\Data\Document;

use App\Data\Applications\AddressData;
use App\Data\Data;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CustomerData extends Data
{
    public function __construct(
        public string $name,
        public ?AddressData $address,
        public string $abn = '',
    ) {
    }

    public static function fromPerson(Person $person): self
    {
        return new static(
            $person->fullname(),
            $person->current_address ? AddressData::fromAddress($person->current_address) : null,
        );
    }

    public static function fromBusiness(Business $business): self
    {
        return new static(
            $business->registered_business_name,
            $business->current_address ? AddressData::fromAddress($business->current_address) : null,
            $business->abn_number,
        );
    }
}
