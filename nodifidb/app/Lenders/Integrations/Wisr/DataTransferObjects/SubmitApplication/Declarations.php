<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class Declarations extends DataTransferObject
{
    public bool $acknowledgeWisrLendingCriteria;

    public bool $electronicCommunicationConsent;

    public bool $hardCreditEnquiryConsent;

    public bool $identityCheckConsent;

    public bool $legalAuthorityToSubmit;

    public bool $privacyConsent;

    public static function fromModel(Person $person): self
    {
        return new static(LenderHelpers::getCommitmentTerms(
            $person->application->getCommittedTermsFromGroupSlug(static::getTermGroup($person->application->loan)), [
                'acknowledgeWisrLendingCriteria' => 'wisr-acknowledge-wisr-criteria-001',
                'electronicCommunicationConsent' => 'wisr-electronic-communication-001',
                'hardCreditEnquiryConsent' => 'wisr-hard-credit-enquiry-001',
                'identityCheckConsent' => 'wisr-identity-check-001',
                'legalAuthorityToSubmit' => 'wisr-legal-authority-001',
                'privacyConsent' => 'wisr-privacy-consent-001',
            ]
        ));
    }

    private static function getTermGroup(Loan $loan): string
    {
        return match (true) {
            $loan->isSecured() => 'wisr-asset-submission',
            default => 'wisr-personal-submission',
        };
    }
}
