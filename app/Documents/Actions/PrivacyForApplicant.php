<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\PrivacyDisclosure;
use App\Models\Application\Person;

class PrivacyForApplicant
{
    public function __invoke(Person $person): PrivacyDisclosure
    {
        return $this->createWithDataFromNodifi($person);
    }

    protected function createWithDataFromNodifi(Person $person): PrivacyDisclosure
    {
        throw_unless(
            $person->application && ($partner = $person->application->loan_writer?->defaultGroup),
            DocumentGenerationFailed::missingData(static::class, 'Application missing Loan Writer\'s default Group')
        );

        return PrivacyDisclosure::forApplicationApplicant(
            application: $person->application,
            applicant: $person,
            partnerLegalEntityName: $partner->legal_name,
            partnerAbn: $partner->abn ?: 'N/A',
            partnerFullAddress: $partner->address ?: 'N/A',
            partnerPhone: $partner->phone ?: 'N/A'
        );
    }
}
