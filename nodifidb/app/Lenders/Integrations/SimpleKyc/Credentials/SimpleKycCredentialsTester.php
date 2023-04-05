<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SimpleKyc\Credentials;

use App\Lenders\Credentials\Testers\CredentialsTester as BaseCredentialsTester;
use App\Nodifi\SimpleKyc\Verify\Contracts\Client;
use Illuminate\Support\Facades\App;

class SimpleKycCredentialsTester extends BaseCredentialsTester
{
    public function test(): bool
    {
        return App::make(Client::class)
            ->setCredentials($this->credentials)
            ->test();
    }
}
