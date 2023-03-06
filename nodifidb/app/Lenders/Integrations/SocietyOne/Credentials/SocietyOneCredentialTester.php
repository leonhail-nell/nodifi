<?php

declare(strict_types=1);

namespace App\Lenders\SocietyOne\Credentials;

use App\Lenders\SocietyOne\Requests\TestCredentialsRequest;
use App\Nodifi\Lenders\Credentials\Testers\CredentialsTester as BaseCredentialsTester;

class SocietyOneCredentialTester extends BaseCredentialsTester
{
    public function test(): bool
    {
        return TestCredentialsRequest::make($this->credentials)
            ->send()
            ->successful();
    }
}
