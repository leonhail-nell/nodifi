<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOne;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\Application;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class TermsAndConditions extends FlexibleDataTransferObject
{
    public bool $creditCheckConsent;

    public bool $electronicCommunicationConsent;

    public bool $privacyDisclosureStatement;

    public static function fromModel(Application $application): self
    {
        return new static(LenderHelpers::getCommitmentTerms(
            $application->getCommittedTermsFromGroupSlug('society-pl-submission'), [
                'privacyDisclosureStatement' => 'society-privacy-disclosure-001',
                'electronicCommunicationConsent' => 'society-privacy-disclosure-001',
                'creditCheckConsent' => 'society-credit-check-001',
            ]
        ));
    }
}
