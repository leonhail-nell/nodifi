<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedCommercial\Exceptions;

use App\Enums\LoanTerm;
use App\Quotes\Institutions\BrandedCommercial\Enums\AgeRange;
use App\Quotes\Institutions\BrandedCommercial\Enums\AllowableResidualYears;
use App\Quotes\Institutions\BrandedCommercial\Enums\CategoryType;
use Exception;

final class BrandedCommercialQuoteException extends Exception
{
    public static function noBaseRateFound(?CategoryType $categoryType, AgeRange $ageRange): self
    {
        return new self(sprintf(
            'No base rate found for category "%s" and age range "%s"',
            $categoryType?->value,
            $ageRange->value
        ));
    }

    public static function noAllowableBalloonPercentageFound(AllowableResidualYears $years, LoanTerm $term): self
    {
        return new self(sprintf(
            'No allowable balloon percentage found for years "%s" and term "%s"',
            $years->value,
            $term->value
        ));
    }
}
