<?php

namespace App\Nodifi\Serviceability\Enum;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\Enum\Enum;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self boarder()
 * @method static self employerProvided()
 * @method static self livingWithParents()
 * @method static self mortgageOwnerOccupied()
 * @method static self ownOutright()
 * @method static self renterAgent()
 * @method static self renterPrivate()
 * @method static bool isBoarder(int|string $value = null)
 * @method static bool isEmployerProvided(int|string $value = null)
 * @method static bool isLivingWithParents(int|string $value = null)
 * @method static bool isMortgageOwnerOccupied(int|string $value = null)
 * @method static bool isOwnOutright(int|string $value = null)
 * @method static bool isRenterAgent(int|string $value = null)
 * @method static bool isRenterPrivate(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class ResidentialStatus extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return array_map('strval', static::values());
    }

    protected static function values(): array
    {
        return [
            'boarder' => 'Boarder',
            'employerProvided' => 'Employer Provided',
            'livingWithParents' => 'Living With Parents',
            'mortgageOwnerOccupied' => 'Mortgage - Owner Occupied',
            'ownOutright' => 'Own Outright',
            'renterAgent' => 'Renter - Agent',
            'renterPrivate' => 'Renter - Private',
        ];
    }
}
