<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\Application;

class TermsAndConditions extends DataTransferObject
{
    public bool $privacyFlag;

    public bool $brokerDeclaration;

    public static function fromApplication(Application $application): self
    {
        return new static(LenderHelpers::getCommitmentTerms(
            $application->getCommittedTermsFromGroupSlug('pepper-asset-submission'),
            [
                'privacyFlag' => 'pepper-privacy-001',
                'brokerDeclaration' => 'pepper-broker-declaration-001',
            ]
        ));
    }
}
