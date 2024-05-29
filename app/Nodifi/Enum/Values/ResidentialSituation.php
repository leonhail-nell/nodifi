<?php

namespace App\Nodifi\Enum\Values;

use App\Concerns\Enum\MakeWhenFilled;
use App\Nodifi\Enum\Kinds\Expense;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use RuntimeException;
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

    public function toExpenseKind(): Expense
    {
        return match (true) {
            $this->isMortgageOwnerOccupied() => Expense::mortgageOwnerOccupied(),
            $this->isOwnOutright() => Expense::ownOutright(),
            $this->isEmployerProvided() => Expense::employerProvided(),
            $this->isRenterAgent() => Expense::renterAgent(),
            $this->isRenterPrivate() => Expense::renterPrivate(),
            $this->isLivingWithParents() => Expense::livingWithParents(),
            $this->isBoarder() => Expense::boarder(),
            default => throw new RuntimeException("Cannot map residential situation `{$this->label}` to expende kind!")
        };
    }
}
