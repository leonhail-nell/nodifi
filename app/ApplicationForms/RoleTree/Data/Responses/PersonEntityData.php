<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Data\Responses;

use App\Data\Data;
use App\Data\KindData;
use App\Enablement\Enums\IndividualDetailsStatus;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PersonEntityData extends Data
{
    public function __construct(
        public string $id,
        public KindData $kind,
        public KindData $parentKind,
        public string $name,
        public string $phone,
        public string $email,
        public bool $isSoleTrader,
        public string $abn,
        public ?IndividualDetailsStatus $privacyStatus,
        public ?IndividualDetailsStatus $factFindStatus,
        public IndividualDetailsStatus $brokerAcknowledgementStatus,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: (string) $person->id,
            kind: KindData::from($person->kind),
            parentKind: KindData::from($person->kind->parent),
            name: $person->display_name,
            phone: $person->mobile_phone ?: $person->other_phone ?: '',
            email: $person->email ?: '',
            isSoleTrader: $person->is_sole_trader,
            abn: $person->is_sole_trader ? ($person->abn ?: '') : '',
            privacyStatus: $person->privacy_disclosure_status,
            factFindStatus: $person->fact_find_status,
            brokerAcknowledgementStatus: $person->broker_acknowledgement_status,
        );
    }
}
