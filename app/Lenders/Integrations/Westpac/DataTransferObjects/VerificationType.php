<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Models\Application\Business;
use App\Models\Application\Person;

final class VerificationType extends DataTransferObject
{
    public ?YesNo $businessCustomer;

    public ?YesNo $customerIdentified;

    public ?YesNo $privacyConsentType;

    public ?PrivacyConsentType $privacyConsent;

    public ?YesNo $bureauClear;

    public ?YesNo $bureauObtained;

    public static function fromBusiness(Business $business)
    {
        return new self([
            'businessCustomer' => YesNo::No,
        ]);
    }

    public static function fromPerson(Person $person): static
    {
        return new self([
            'businessCustomer' => YesNo::No,
            'privacyConsent' => PrivacyConsentType::make(),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray(), except: [
            'PrivacyConsentType',
        ]));
    }
}
