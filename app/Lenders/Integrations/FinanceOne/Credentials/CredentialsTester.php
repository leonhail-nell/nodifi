<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Credentials;

use App\Lenders\Credentials\Testers\CredentialsTester as BaseCredentialsTester;
use App\Lenders\Integrations\FinanceOne\Requests\GetBrokerPermissionRequest;

class CredentialsTester extends BaseCredentialsTester
{
    public function test(): bool
    {
        return collect(
            GetBrokerPermissionRequest::make($this->credentials)->send()->json('data') ?: []
        )->contains('brokerId', $this->credentials->brokerId);
    }
}
