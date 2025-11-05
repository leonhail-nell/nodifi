<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Enums\Concerns\TriesFromNull;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Country;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\Enum\Enum;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self citizen()
 * @method static self pr()
 * @method static self other()
 * @method static bool isCitizen(int|string $value = null)
 * @method static bool isPr(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class ResidencyStatus extends Enum
{
    use TriesFromNull;

    public static function fromPerson(Person $person): ?self
    {
        return match (true) {
            Country::tryFromNull($person->primary_country_of_citizenship)?->isAustralia() => self::citizen(),
            default => self::tryFromNull($person->lender_pepper_residency),
        };
    }

    protected static function values(): array
    {
        return [
            'citizen' => 'Citizen',
            'pr' => 'PR',
            'other' => 'Other',
        ];
    }
}
