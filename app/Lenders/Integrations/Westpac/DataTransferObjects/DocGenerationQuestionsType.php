<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use Carbon\CarbonInterface;

final class DocGenerationQuestionsType extends DataTransferObject
{
    public string $UniqueID;

    public ?YesNo $isMasterFacilityAgreement;

    public ?string $isExistingMasterFacilityAgreement;

    public ?CarbonInterface $existingMasterFacilityAgreementDate;

    public ?string $existingMasterFacilityAgreementReferenceNumber;

    public ?YesNo $isCoverLetterRequired;

    public ?YesNo $isStatutoryDeclarationRequired;

    public ?YesNo $isAssetInspectionFromRequired;

    public ?string $requiredGuaranteeType;

    public ?YesNo $isMasterRentalAgreement;

    public ?string $isExistingMasterRentalAgreement;

    public ?CarbonInterface $existingMasterRentalAgreementDate;

    public ?string $existingMasterRentalAgreementReferenceNumber;

    public ?YesNo $isWaiverOfLegalAdviceRequired;

    public ?YesNo $isCustomerSecurityAgreementRequired;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
