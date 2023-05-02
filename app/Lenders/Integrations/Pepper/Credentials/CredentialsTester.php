<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Credentials;

use App\Lenders\Credentials\Testers\CredentialsTester as BaseCredentialsTester;
use App\Lenders\Integrations\Pepper\Requests\Consumer\TestCredentialsRequest;

class CredentialsTester extends BaseCredentialsTester
{
    public function test(): bool
    {
        return TestCredentialsRequest::make($this->credentials)
            ->send()
            ->successful();
    }
}
