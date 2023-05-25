<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use Carbon\CarbonInterface;

final class DocGenerationQuestionsType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\YesNo $isMasterFacilityAgreement;

    public ?string $isExistingMasterFacilityAgreement;

    public ?CarbonInterface $existingMasterFacilityAgreementDate;

    public ?string $existingMasterFacilityAgreementReferenceNumber;

    public ?Enum\YesNo $isCoverLetterRequired;

    public ?Enum\YesNo $isStatutoryDeclarationRequired;

    public ?Enum\YesNo $isAssetInspectionFromRequired;

    public ?string $requiredGuaranteeType;

    public ?Enum\YesNo $isMasterRentalAgreement;

    public ?string $isExistingMasterRentalAgreement;

    public ?CarbonInterface $existingMasterRentalAgreementDate;

    public ?string $existingMasterRentalAgreementReferenceNumber;

    public ?Enum\YesNo $isWaiverOfLegalAdviceRequired;

    public ?Enum\YesNo $isCustomerSecurityAgreementRequired;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
