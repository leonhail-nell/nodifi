<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use App\Models\Application\Business;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Kinds;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class BusinessData extends Data
{
    public function __construct(
        public readonly ApplicantType $applicantType,
        public readonly string $id,
        public readonly string $name,
        public readonly ?Kinds\Business $businessType,
        public readonly ?string $abn,
    ) {}

    public static function fromBusiness(Business $business): self
    {
        return new self(
            applicantType: ApplicantType::business(),
            id: $business->id,
            name: $business->display_name,
            businessType: $business->kind_type,
            abn: $business->abn_number
        );
    }
}
