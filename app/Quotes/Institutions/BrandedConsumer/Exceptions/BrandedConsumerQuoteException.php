<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedConsumer\Exceptions;

use App\Quotes\Institutions\BrandedConsumer\Enums\AssetCondition;
use App\Quotes\Institutions\BrandedConsumer\Enums\CategoryType;
use App\Quotes\Institutions\BrandedConsumer\Enums\EquifaxScoreRange;
use Exception;

final class BrandedConsumerQuoteException extends Exception
{
    public static function noBaseRateFound(
        ?CategoryType $categoryType,
        AssetCondition $assetCondition,
        EquifaxScoreRange $equifaxScoreRange,
    ): self {
        return new self(sprintf(
            'No base rate found for category "%s", asset condition "%s" and equifax score range "%s"',
            $categoryType?->value,
            $equifaxScoreRange->value,
            $assetCondition->value
        ));
    }
}
