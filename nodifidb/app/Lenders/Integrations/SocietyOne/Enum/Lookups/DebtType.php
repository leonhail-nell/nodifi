<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Enum\Lookups;

use App\Nodifi\Enum\Values\Lookups\Lookup;

/**
 * @method static self creditCardOverdraft()
 * @method static self mortgage()
 * @method static self personalLoanCarLoan()
 * @method static bool isCreditCardOverdraft(int|string $value = null)
 * @method static bool isMortgage(int|string $value = null)
 * @method static bool isPersonalLoanCarLoan(int|string $value = null)
 */
class DebtType extends Lookup
{
    //
}
