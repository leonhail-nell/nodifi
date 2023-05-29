<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;

final class PartyType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $applicationType;

    public ?YesNo $primaryApplicant;

    public ?int $applicantIndex;

    public ?Enum\ApplicantType $applicantType;

    public ?Enum\ApplicantRole $applicantRole;

    public ?VerificationType $verification;

    public ?YesNo $hasAssetsLiabilities;

    public ?YesNo $hasFinancialAnalysis;

    public ?YesNo $isPropertyOwner;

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

    public ?YesNo $orgIdUpdated;

    public ?string $CIGSStatus;

    public ?CreditBureauCheckType $creditBureauCheck;

    public ?string $partnershipReference;

    public ?string $purposeOfBusinessRelationship;

    public ?string $sourceOfFund;

    public ?string $sourceOfWealth;

    public ?YesNo $ApraRegulated;

    public ?BeneficialOwnershipsType $beneficialOwnerships;

    public ?Enum\EntityType $entityType;

    public ?Enum\EntitySubType $entitySubType;

    public ?YesNo $insuredParty;

    public ?YesNo $isCompanyListed;

    public ?YesNo $isBorrowerTrustee;

    public ?string $trustName;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
