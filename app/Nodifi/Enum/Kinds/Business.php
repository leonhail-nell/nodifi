<?php

namespace App\Nodifi\Enum\Kinds;

use App\MyCRM\Enums\PartyType;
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
    public function toMyCRM(): PartyType
    {
        return match (true) {
            $this->isCompany() => PartyType::Company,
            $this->isTrust() => PartyType::Trust,
            $this->isPartnership() => PartyType::Partnership,
            default => PartyType::Unknown,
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
