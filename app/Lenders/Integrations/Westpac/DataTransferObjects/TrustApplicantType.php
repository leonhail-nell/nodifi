<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class TrustApplicantType extends DataTransferObject
{
    public string $UniqueID;

    public ?int $applicantIndex;

    public ?Enum\ApplicantRole $applicantRole;

    public ?Enum\ApplicantType $applicantType;

    public ?string $applicationType;

    public ?Enum\YesNo $apraRegulated;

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

    public ?Enum\YesNo $hasAssetsLiabilities;

    public ?Enum\YesNo $hasFinancialAnalysis;

    public ?string $industry;

    public ?Enum\YesNo $insuredParty;

    public ?Enum\YesNo $isBorrowerTrustee;

    public ?Enum\YesNo $isCompanyListed;

    public ?Enum\YesNo $isPropertyOwner;

    public ?Money $mortgageBalance;

    public ?string $natureOfBusiness;

    public ?CompanyOrgIdResultType $orgIdResult;

    public ?Enum\YesNo $orgIdUpdated;

    public ?string $orgRegisteredForGST;

    public ?string $partnershipReference;

    public ?Enum\YesNo $primaryApplicant;

    public ?Money $propertyValue;

    public ?string $purposeOfBusinessRelationship;

    public ?string $riskGrade;

    public ?string $settlorOfTrust;

    public ?string $sourceOfFund;

    public ?string $sourceOfWealth;

    public ?TrustBeneficiariesType $trustBeneficiaries;

    public ?CarbonInterface $trustDeed;

    public ?TrusteesType $trustees;

    public ?TrusteesInformationType $trusteesInformation;

    public ?string $trustName;

    public ?Enum\TrustApplicant\TrustType $trustType;

    public ?TrustVariationsType $trustVariations;

    public ?VerificationType $verification;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
