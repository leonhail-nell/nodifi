<?php

namespace App\Nodifi\Enum\Kinds;

use App\Enums\MyCRM\Engagement\EntityPartyType;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self company()
 * @method static self partnership()
 * @method static self trust()
 * @method static bool isCompany(int|string $value = null)
 * @method static bool isPartnership(int|string $value = null)
 * @method static bool isTrust(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Business extends Kind
{
    public function toMyCRM(): EntityPartyType
    {
        return match (true) {
            $this->isCompany() => EntityPartyType::Company,
            $this->isTrust() => EntityPartyType::Trust,
            default => EntityPartyType::Unknown,
        };
    }

    public function toLoanKind(): Loan
    {
        return match (true) {
            $this->isPartnership() => Loan::partnership(),
            $this->isTrust() => Loan::trust(),
            default => Loan::company(),
        };
    }
}
