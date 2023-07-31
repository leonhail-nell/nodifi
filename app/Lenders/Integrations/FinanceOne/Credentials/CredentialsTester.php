<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Credentials;

use App\Lenders\Credentials\Testers\CredentialsTester as BaseCredentialsTester;
use App\Lenders\Integrations\FinanceOne\Requests\GetProductTypesRequest;

class CredentialsTester extends BaseCredentialsTester
{
    public function test(): bool
    {
        return GetProductTypesRequest::make($this->credentials)
            ->send()
            ->successful();
    }
}
