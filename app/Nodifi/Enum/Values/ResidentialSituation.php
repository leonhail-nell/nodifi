<?php

namespace App\Nodifi\Enum\Values;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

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
class ResidentialSituation extends Value
{
    public function isPropertyOwner(): bool
    {
        return $this->isOwnOutright() || $this->isMortgageOwnerOccupied();
    }
}
