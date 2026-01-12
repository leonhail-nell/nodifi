<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Data\Responses;

use App\Data\Data;
use App\Data\KindData;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class OrphanEntityData extends Data
{
    public function __construct(
        public string $id,
        public ?KindData $entityType,
        public string $name,
        public ?string $phone,
        public ?string $email,
        public ?string $abn,
        public ?string $acn,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: (string) $person->id,
            entityType: KindData::tryFrom($person->kind),
            name: $person->display_name,
            phone: $person->mobile_phone ?: $person->other_phone ?: null,
            email: $person->email ?: null,
            abn: null,
            acn: null,
        );
    }

    public static function fromBusiness(Business $business): self
    {
        return new self(
            id: (string) $business->id,
            entityType: KindData::tryFrom($business->kind),
            name: $business->display_name,
            phone: null,
            email: null,
            abn: $business->abn_number ?: null,
            acn: $business->acn_number ?: null,
        );
    }
}
