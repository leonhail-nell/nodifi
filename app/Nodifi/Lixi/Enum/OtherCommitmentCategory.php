<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Enums\LivingExpenseType;
use App\Nodifi\Lixi\Enum;
use App\Nodifi\Lixi\Enum\Concerns\IdentifiesExpenseTypes;
use App\Nodifi\Lixi\Enum\Contracts\ExpenseIdentifier;

/**
 * @method static self board()
 * @method static self childMaintenance()
 * @method static self childAndSpousalMaintenance()
 * @method static self other()
 * @method static self rent()
 * @method static bool isBoard(int|string $value = null)
 * @method static bool isChildMaintenance(int|string $value = null)
 * @method static bool isChildAndSpousalMaintenance(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isRent(int|string $value = null)
 */
class OtherCommitmentCategory extends Enum implements ExpenseIdentifier
{
    use IdentifiesExpenseTypes;

    protected static function values(): array
    {
        return [
            'board' => 'Board',
            'childMaintenance' => 'Child Maintenance',
            'childAndSpousalMaintenance' => 'Child and Spousal Maintenance',
            'other' => 'Other',
            'rent' => 'Rent',
        ];
    }

    public function toNodifi(): ?string
    {
        return [
            'childMaintenance' => LivingExpenseType::FamilyMaintenance->value,
            'childAndSpousalMaintenance' => LivingExpenseType::FamilyMaintenance->value,
            'other' => 'living_other_living_expenses',
        ][$this->label] ?? $this->value;
    }

    public function expenseKind(): ?string
    {
        return [
            'board' => '11-3',
            'childMaintenance' => '11-16',
            'childAndSpousalMaintenance' => '11-16',
            'other' => '11-33',
            'rent' => '11-8',
        ][$this->label] ?? null;
    }
}
