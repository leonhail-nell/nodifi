<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use Carbon\CarbonInterface;

final class PrivacyConsentType extends DataTransferObject
{
    public Enum\PrivacyConsentType $privacyConsentType = Enum\PrivacyConsentType::Electronic;

    public ?Enum\AdditionalSecurity\Status $status;

    public ?CarbonInterface $timeStamp;

    public function toArray(): array
    {
        return array_filter(array_of_strings(array_merge(parent::toArray(), [
            'TimeStamp' => $this->timeStamp?->format('j/n/Y'),
        ])));
    }
}
