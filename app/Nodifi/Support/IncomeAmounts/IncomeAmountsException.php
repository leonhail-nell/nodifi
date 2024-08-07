<?php

declare(strict_types=1);

namespace App\Nodifi\Support\IncomeAmounts;

use App\Models\Application\Income;
use Exception;

final class IncomeAmountsException extends Exception
{
    public const int CODE_INCOME_CANNOT_HAVE_AMOUNT = 1;

    public static function incomeCannotHaveAmount(Income $income): self
    {
        return new self(
            sprintf(
                'The income `%s` of kind `%s` cannot have an income amount.',
                $income->id,
                $income->kind_id
            ),
            self::CODE_INCOME_CANNOT_HAVE_AMOUNT,
        );
    }
}
