<?php

declare(strict_types=1);

namespace App\Enablement\Data;

use App\Data\KindData;
use App\Enablement\Enums\IndividualDetailsStatus;
use App\Models\Application\Part;
use App\Models\Application\Person;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndividualDetailsData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public string $mobileNumber,
        public ?string $role,
        public IndividualDetailsStatus $privacyStatement,
        public ?IndividualDetailsStatus $creditGuide,
        public IndividualDetailsStatus $factFind,
        public ?IndividualDetailsStatus $bid,
        public ?IndividualDetailsStatus $cpdd,
    ) {}

    public static function fromPerson(Person $person, Part $part): self
    {
        return new static(
            id: $person->id,
            name: $person->displayName,
            email: $person->email ?: '',
            mobileNumber: $person->mobile_phone ?: '',
            role: KindData::from($part->kind)->name,
            privacyStatement: $person->privacy_disclosure_status,
            creditGuide: $person->credit_guide_and_quote_status,
            factFind: $person->fact_find_status,
            bid: $person->application->bid_status,
            cpdd: $person->application->cpdd_status,
        );
    }
}
