<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;

final class PartyType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $applicationType;

    public ?Enum\YesNo $primaryApplicant;

    public ?int $applicantIndex;

    public ?Enum\ApplicantType $applicantType;

    public ?Enum\ApplicantRole $applicantRole;

    public ?VerificationType $verification;

    public ?Enum\YesNo $hasAssetsLiabilities;

    public ?Enum\YesNo $hasFinancialAnalysis;

    public ?Enum\YesNo $isPropertyOwner;

    public ?Money $propertyValue;

    public ?Money $mortgageBalance;

    public ?ContactDetailsType $contactDetails;

    public ?string $contactName;

    public ?string $contactJobPosition;

    public ?string $industry;

    public ?FinancialAnalysisType $financialAnalysis;

    public ?string $natureOfBusiness;

    public ?string $CISKey;

    public ?string $connectionID;

    public ?string $riskGrade;

    public ?Enum\YesNo $orgIdUpdated;

    public ?string $CIGSStatus;

    public ?CreditBureauCheckType $creditBureauCheck;

    public ?string $partnershipReference;

    public ?string $purposeOfBusinessRelationship;

    public ?string $sourceOfFund;

    public ?string $sourceOfWealth;

    public ?Enum\YesNo $apraRegulated;

    public ?BeneficialOwnershipsType $beneficialOwnerships;

    public ?Enum\EntityType $entityType;

    public ?Enum\EntitySubType $entitySubType;

    public ?Enum\YesNo $insuredParty;

    public ?Enum\YesNo $isCompanyListed;

    public ?Enum\YesNo $isBorrowerTrustee;

    public ?string $trustName;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
