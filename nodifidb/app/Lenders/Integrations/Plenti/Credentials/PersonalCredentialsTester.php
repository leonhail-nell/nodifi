<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Credentials;

use App\Lenders\Integrations\Plenti\Requests\TestPersonalCredentialsRequest;
use App\Nodifi\Lenders\Credentials\Testers\CredentialsTester as BaseCredentialsTester;

class PersonalCredentialsTester extends BaseCredentialsTester
{
    public function test(): bool
    {
        return TestPersonalCredentialsRequest::make($this->credentials)
            ->send()
            ->successful();
    }
}
