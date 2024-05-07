<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Data\Responses;

use App\Data\Data;
use App\Data\KindData;
use App\Models\Application\Business;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessEntityData extends Data
{
    public function __construct(
        public string $id,
        public KindData $kind,
        public KindData $parentKind,
        public string $name,
        public string $abn,
        public string $acn,
    ) {
    }

    public static function fromBusiness(Business $business): self
    {
        return new static(
            id: (string) $business->id,
            kind: KindData::from($business->kind),
            parentKind: KindData::from($business->kind->parent),
            name: $business->display_name,
            abn: $business->abn_number ?: '',
            acn: $business->acn_number ?: ''
        );
    }
}
