<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Exceptions;

use App\Models\Application\Calculator;
use InvalidArgumentException;

class InvalidInputException extends InvalidArgumentException
{
    public static function brokerageAmountOrPercentage(): static
    {
        return new self('Brokerage may be specified as either amount or percentage.');
    }

    public static function unsupportedCalculator(Calculator $calculator): static
    {
        return new self("Unsupported calculator type `{$calculator->type->value}`.");
    }
}
