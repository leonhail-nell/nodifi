<?php

declare(strict_types=1);

namespace App\Lenders\Plenti\Credentials;

use App\Lenders\Plenti\Requests\TestAssetCredentialsRequest;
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
