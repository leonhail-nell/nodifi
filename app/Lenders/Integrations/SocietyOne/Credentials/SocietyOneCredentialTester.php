<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Credentials;

use App\Lenders\Credentials\Testers\CredentialsTester;
use App\Lenders\Integrations\SocietyOne\Requests\TestCredentialsRequest;

class SocietyOneCredentialTester extends CredentialsTester
{
    public function test(): bool
    {
        return TestCredentialsRequest::make($this->credentials)
            ->send()
            ->successful();
    }
}
