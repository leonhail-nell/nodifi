<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use Carbon\CarbonInterface;

final class PrivacyConsentType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\PrivacyConsentType $privacyConsentType;

    public ?Enum\AdditionalSecurity\Status $status;

    public ?CarbonInterface $timeStamp;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
