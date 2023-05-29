<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;

final class VerificationType extends DataTransferObject
{
    public string $UniqueID;

    public ?YesNo $businessCustomer;

    public ?YesNo $customerIdentified;

    public ?YesNo $privacyConsentType;

    public ?PrivacyConsentType $privacyConsent;

    public ?YesNo $bureauClear;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
