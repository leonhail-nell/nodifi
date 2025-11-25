<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\ApplicationForms\Data\Responses\AddressData;
use App\Data\Data;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Models\Application\Person;
use DateTimeInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessDetailsData extends Data
{
    public function __construct(
        public string $abn,
        public ?DateTimeInterface $abnRegisteredDate,
        public bool $isGstRegistered,
        public ?DateTimeInterface $gstRegisteredDate,
        public ?AnzsicDescription $industry,
        public ?AddressData $primaryBusinessAddress,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            abn: $person->abn ?: '',
            abnRegisteredDate: $person->abn_registration_date,
            isGstRegistered: filled($person->gst_registration_date),
            gstRegisteredDate: $person->gst_registration_date,
            industry: $person->anzsic_code?->toDescription(),
            primaryBusinessAddress: filled($person->primaryBusinessLocation) ? AddressData::fromAddress($person->primaryBusinessLocation) : null,
        );
    }
}
