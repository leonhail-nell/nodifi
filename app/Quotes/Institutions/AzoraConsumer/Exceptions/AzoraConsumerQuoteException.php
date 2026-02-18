<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AzoraConsumer\Exceptions;

use App\Quotes\Institutions\AzoraConsumer\Enums\CreditScore;
use Exception;

final class AzoraConsumerQuoteException extends Exception
{
    public static function noBaseRateFound(
        CreditScore $creditScore,
    ): self {
        return new self("No base rate found for credit score range '{$creditScore->value}'");
    }
}
