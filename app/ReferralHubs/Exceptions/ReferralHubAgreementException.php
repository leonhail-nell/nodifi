<?php

declare(strict_types=1);

namespace App\ReferralHubs\Exceptions;

use Illuminate\Validation\ValidationException;

class ReferralHubAgreementException extends ValidationException
{
    public static function noAgreementExists(): self
    {
        return self::withMessages([
            'referralHubAgreement' => 'Referral hub agreement can not be terminated as no agreement has been executed between parties.',
        ]);
    }
}
