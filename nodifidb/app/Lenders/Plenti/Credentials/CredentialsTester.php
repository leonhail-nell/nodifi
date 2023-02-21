<?php

declare(strict_types=1);

namespace App\Lenders\Plenti\Credentials;

use App\Lenders\Plenti\Requests\TestCredentialsRequest;
use App\Nodifi\Lenders\Credentials\Testers\CredentialsTester as BaseCredentialsTester;

class CredentialsTester extends BaseCredentialsTester
{
    public function test(): bool
    {
        return TestCredentialsRequest::make($this->credentials)
            ->send()
            ->successful();
    }
}
