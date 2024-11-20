<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Exceptions;

use Illuminate\Validation\ValidationException;

class QuoteException extends ValidationException
{
    public static function unableToCreateLenderComparisonForUnsecuredLoan(): self
    {
        return self::withMessages([
            'Unable to create lender comparison for a personal loan.',
        ]);
    }
}
