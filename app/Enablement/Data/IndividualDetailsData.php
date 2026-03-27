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
        public string $individualId,
        public string $name,
        public string $email,
        public string $mobileNumber,
        public ?string $role,
        public ?IndividualDetailsStatus $privacyStatementStatus,
        public ?IndividualDetailsStatus $creditGuideStatus,
        public ?IndividualDetailsStatus $factFindStatus,
        public ?IndividualDetailsStatus $bidStatus,
        public ?IndividualDetailsStatus $cpdStatus,
        public ?IndividualDetailsStatus $brokerAcknowledgementStatus,
    ) {}

    public static function fromPerson(Person $person, Part $part): self
    {
        return new self(
            id: $person->id,
            individualId: $person->individual_id ?: '',
            name: $person->display_name,
            email: $person->email ?: '',
            mobileNumber: $person->mobile_phone ?: '',
            role: KindData::from($part->kind)->name,
            privacyStatementStatus: $person->privacy_disclosure_status,
            creditGuideStatus: $person->credit_guide_and_quote_status,
            factFindStatus: $person->fact_find_status,
            bidStatus: $person->bid_status,
            cpdStatus: $person->application?->cpd_status,
            brokerAcknowledgementStatus: $person->broker_acknowledgement_status,
        );
    }
}
