<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\MoneyTechCommercial\Exceptions;

use App\Quotes\Institutions\MoneyTechCommercial\Enums\AssetType;
use Exception;

final class MoneyTechCommercialQuoteException extends Exception
{
    public static function noBaseRateFound(?AssetType $ageRange, bool $hasProperty): self
    {
        return new self(sprintf(
            'No base rate found for asset type "%s" %s',
            $ageRange?->value,
            $hasProperty ? 'with Property' : 'without Property',
        ));
    }
}
