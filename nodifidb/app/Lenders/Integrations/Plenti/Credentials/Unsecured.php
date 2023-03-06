<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Credentials;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Plenti\Credentials\PersonalCredentialsTester;
use App\Nodifi\Lenders\Credentials\Testers\CredentialsTester as BaseCredentialsTester;
use Illuminate\Support\Arr;

class Unsecured extends Plenti
{
    public const LENDER_QUOTE_ALGORITHM = 'api-personal-plenti';

    protected string $experience = 'PersonalLoanBroker';

    public function makeTester(): BaseCredentialsTester
    {
        return new PersonalCredentialsTester($this);
    }

    public static function default(): Credentials
    {
        $credentials = config('services.plenti');

        return static::make([
            'partner-id' => Arr::get($credentials, 'partner-personal-id'),
            'broker-email' => Arr::get($credentials, 'email'),
        ]);
    }
}
