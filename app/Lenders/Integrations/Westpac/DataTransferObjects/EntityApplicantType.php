<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;

final class EntityApplicantType extends DataTransferObject
{
    public string $UniqueID;

    public ?int $applicantIndex;

    public ?Enum\ApplicantRole $applicantRole;

    public ?Enum\ApplicantType $applicantType;

    public ?string $applicationType;

    public ?YesNo $ApraRegulated;

    public ?BeneficialOwnershipsType $beneficialOwnerships;

    public ?string $CIGSStatus;

    public ?string $CISKey;

    public ?CompanyNameType $companyName;

    public ?CompanyNumberType $companyNumber;

    public ?string $connectionID;

    public ?ContactDetailsType $contactDetails;

    public ?string $contactJobPosition;

    public ?string $contactName;

    public ?CreditBureauCheckType $creditBureauCheck;

    public ?Enum\EntitySubType $entitySubType;

    public ?Enum\EntityType $entityType;

    public ?FinancialAnalysisType $financialAnalysis;

    public ?YesNo $hasAssetsLiabilities;

    public ?YesNo $hasFinancialAnalysis;

    public ?string $industry;

    public ?YesNo $insuredParty;

    public ?YesNo $isBorrowerTrustee;

    public ?YesNo $isCompanyListed;

    public ?YesNo $isPropertyOwner;

    public ?Money $mortgageBalance;

    public ?string $natureOfBusiness;

    public ?string $officeHolders;

    public ?CompanyOrgIdResultType $orgIdResult;

    public ?YesNo $orgIdUpdated;

    public ?string $orgRegisteredForGST;

    public ?string $partnershipReference;

    public ?YesNo $primaryApplicant;

    public ?Money $propertyValue;

    public ?string $purposeOfBusinessRelationship;

    public ?RelatedPartiesInformationType $relatedPartiesInformation;

    public ?string $riskGrade;

    public ?string $sourceOfFund;

    public ?string $sourceOfWealth;

    public ?string $trustName;

    public ?VerificationType $verification;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
