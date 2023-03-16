<?php

declare(strict_types=1);

namespace App\Nodifi\FillApplication;

use InvalidArgumentException;

class FillApplicationException extends InvalidArgumentException
{
    public static function missingStrategy(string $strategy)
    {
        return new static(sprintf('Fill application strategy does not exist: %s', $strategy));
    }
}
