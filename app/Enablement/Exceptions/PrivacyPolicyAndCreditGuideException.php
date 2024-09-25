<?php

declare(strict_types=1);

namespace App\Enablement\Exceptions;

use Illuminate\Validation\ValidationException;

class PrivacyPolicyAndCreditGuideException extends ValidationException
{
    public static function personNotAssociatedToApplication(): self
    {
        return self::withMessages([
            'person' => 'The person provided is not associated with this application.',
        ]);
    }

    public static function insufficientPersonInformation(): self
    {
        return self::withMessages([
            'person' => 'The recipient needs a valid first name, last name, mobile number and email associated to them before documents can be sent.',
        ]);
    }
}
