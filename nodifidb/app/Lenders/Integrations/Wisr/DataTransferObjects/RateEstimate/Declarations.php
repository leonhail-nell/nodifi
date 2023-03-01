<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use Spatie\DataTransferObject\DataTransferObject;

final class Declarations extends DataTransferObject
{
    public bool $accessSeekerCreditReportConsent;

    public bool $electronicCommunicationConsent;

    public bool $meetsEligibility;

    public bool $privacyConsent;

    public static function fromModel(Application $application): self
    {
        return new static(LenderHelpers::getCommitmentTerms(
            $application->getCommittedTermsFromGroupSlug(static::getTermGroup($application->loan)), [
                'accessSeekerCreditReportConsent' => 'wisr-access-seeker-001',
                'electronicCommunicationConsent' => 'wisr-electronic-communication-001',
                'meetsEligibility' => 'wisr-meets-eligibility-001',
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
