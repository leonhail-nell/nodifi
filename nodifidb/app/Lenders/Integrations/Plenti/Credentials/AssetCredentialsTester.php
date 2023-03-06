<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Credentials;

use App\Lenders\Integrations\Plenti\Requests\TestAssetCredentialsRequest;
use App\Nodifi\Lenders\Credentials\Testers\CredentialsTester as BaseCredentialsTester;

class AssetCredentialsTester extends BaseCredentialsTester
{
    public function test(): bool
    {
        return TestAssetCredentialsRequest::make($this->credentials)
            ->send()
            ->successful();
    }
}
