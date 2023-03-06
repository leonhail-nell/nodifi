<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Credentials;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Plenti\Credentials\AssetCredentialsTester;
use App\Nodifi\Lenders\Credentials\Testers\CredentialsTester as BaseCredentialsTester;
use Illuminate\Support\Arr;

class Secured extends Plenti
{
    public const LENDER_QUOTE_ALGORITHM = 'nod-asset-plenti';

    protected string $experience = 'Standard';

    public function makeTester(): BaseCredentialsTester
    {
        return new AssetCredentialsTester($this);
    }

    public static function default(): Credentials
    {
        $credentials = config('services.plenti');

        return static::make([
            'partner-id' => Arr::get($credentials, 'partner-asset-id'),
            'broker-email' => Arr::get($credentials, 'email'),
        ]);
    }
}
