<?php

declare(strict_types=1);

namespace App\Nodifi\Support\AddCrmPart;

use Exception;

class AddCrmPartException extends Exception
{
    const UNSET_MODELS = 1;

    public static function unsetModels(): self
    {
        return new self(
            'Cannot add relationship as the parent, child, and/or part model have not been set in `AddCrmPart`.',
            static::UNSET_MODELS
        );
    }
}
