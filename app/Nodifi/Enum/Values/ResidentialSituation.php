<?php

namespace App\Nodifi\Enum\Values;

use App\Concerns\Enum\MakeWhenFilled;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self mortgageOwnerOccupied()
 * @method static self ownOutright()
 * @method static self employerProvided()
 * @method static self renterAgent()
 * @method static self renterPrivate()
 * @method static self livingWithParents()
 * @method static self boarder()
 * @method static bool isMortgageOwnerOccupied(int|string $value = null)
 * @method static bool isOwnOutright(int|string $value = null)
 * @method static bool isEmployerProvided(int|string $value = null)
 * @method static bool isRenterAgent(int|string $value = null)
 * @method static bool isRenterPrivate(int|string $value = null)
 * @method static bool isLivingWithParents(int|string $value = null)
 * @method static bool isBoarder(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class ResidentialSituation extends Value
{
    use MakeWhenFilled;

    public function isPropertyOwner(): bool
    {
        return $this->isOwnOutright() || $this->isMortgageOwnerOccupied();
    }
}
