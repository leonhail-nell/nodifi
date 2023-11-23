<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Credentials;

use App\Lenders\Credentials\Testers\CredentialsTester as BaseCredentialsTester;
use App\Lenders\Integrations\Macquarie\Requests\TestAuthRequest;
use App\Lenders\Integrations\Macquarie\Requests\TestQuoteRequest;

class CredentialsTester extends BaseCredentialsTester
{
    public function auth(): ?string
    {
        return TestAuthRequest::make($this->credentials)
            ->send()
            ->json('access_token');
    }

    public function test(): bool
    {
        if (is_null($this->auth())) {
            return false;
        }

        return TestQuoteRequest::make($this->credentials, $this->auth())
            ->send()
            ->successful();
    }
}
