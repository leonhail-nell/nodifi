<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Exceptions;

use App\Enums\Applications\ProductType;
use App\Models\Application\Calculator;
use InvalidArgumentException;

class InvalidInputException extends InvalidArgumentException
{
    public static function brokerageAmountOrPercentage(): self
    {
        return new self('Brokerage may be specified as either amount or percentage.');
    }

    public static function unsupportedCalculator(Calculator $calculator): self
    {
        return new self("Unsupported calculator type `{$calculator->type->value}`.");
    }

    public static function unsupportedProductType(ProductType $productType): self
    {
        return new self("Unsupported product type `{$productType->value}`.");
    }
}
