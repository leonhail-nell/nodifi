<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Credentials;

use App\Lenders\Credentials\Testers\CredentialsTester as BaseCredentialsTester;
use App\Lenders\Integrations\Plenti\Requests\TestAssetCredentialsRequest;

class SecuredCredentialsTester extends BaseCredentialsTester
{
    public function test(): bool
    {
        return TestAssetCredentialsRequest::make($this->credentials)
            ->send()
            ->successful();
    }
}
