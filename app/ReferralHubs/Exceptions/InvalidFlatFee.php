<?php

declare(strict_types=1);

namespace App\ReferralHubs\Exceptions;

use InvalidArgumentException;

class InvalidFlatFee extends InvalidArgumentException
{
    public static function invalidMaximumValue(): self
    {
        return new self('Maximum financed amount must be greater than minimum financed amount');
    }
}
