<?php

declare(strict_types=1);

namespace App\Lenders\SocietyOne\Credentials;

use App\Lenders\SocietyOne\Requests\TestCredentialsRequest;
use App\Nodifi\Lenders\Credentials\Testers\CredentialTester;

class SocietyOneCredentialTester extends CredentialTester
{
    public function test(): bool
    {
        return TestCredentialsRequest::make($this->credentials)
            ->send()
            ->successful();
    }
}
