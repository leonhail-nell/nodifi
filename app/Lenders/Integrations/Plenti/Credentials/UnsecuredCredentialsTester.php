<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Credentials;

use App\Lenders\Credentials\Testers\CredentialsTester as BaseCredentialsTester;
use App\Lenders\Integrations\Plenti\Requests\TestPersonalCredentialsRequest;

class UnsecuredCredentialsTester extends BaseCredentialsTester
{
    public function test(): bool
    {
        return TestPersonalCredentialsRequest::make($this->credentials)
            ->send()
            ->successful();
    }
}
