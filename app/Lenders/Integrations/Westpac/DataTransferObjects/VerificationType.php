<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class VerificationType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\YesNo $businessCustomer;

    public ?Enum\YesNo $customerIdentified;

    public ?Enum\YesNo $privacyConsentType;

    public ?PrivacyConsentType $privacyConsent;

    public ?Enum\YesNo $bureauClear;

    public ?Enum\YesNo $bureauObtained;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
