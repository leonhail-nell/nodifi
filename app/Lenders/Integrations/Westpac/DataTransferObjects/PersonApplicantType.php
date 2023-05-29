<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class PersonApplicantType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $ABN;

    public ?int $age;

    public ?int $applicantIndex;

    public ?Enum\ApplicantRole $applicantRole;

    public ?Enum\ApplicantType $applicantType;

    public ?string $applicationType;

    public ?YesNo $ApraRegulated;

    public ?YesNo $beneficialOwner;

    public ?BeneficialOwnershipsType $beneficialOwnerships;

    public ?string $CIGSStatus;

    public ?string $CISKey;

    public ?string $connectionID;

    public ?ContactDetailsType $contactDetails;

    public ?string $contactJobPosition;

    public ?string $contactName;

    public ?CreditBureauCheckType $creditBureauCheck;

    public ?CarbonInterface $currentIndustryStartDate;

    public ?string $currentOccupation;

    public ?CarbonInterface $dateOfBirth;

    public ?DependentsType $dependents;

    public ?DriversLicenceType $driversLicence;

    public ?EmploymentsType $employments;

    public ?Enum\EntitySubType $entitySubType;

    public ?Enum\EntityType $entityType;

    public ?FinancialAnalysisType $financialAnalysis;

    public ?YesNo $hasAssetsLiabilities;

    public ?YesNo $hasFinancialAnalysis;

    public ?string $industry;

    public ?YesNo $insuredParty;

    public ?YesNo $isActiveGuarantor;

    public ?YesNo $isBorrowerTrustee;

    public ?YesNo $isCompanyListed;

    public ?YesNo $isDirector;

    public ?YesNo $isPropertyOwner;

    public ?MaritalStatusType $maritalStatus;

    public ?Money $mortgageBalance;

    public ?string $mothersMaidenName;

    public ?string $natureOfBusiness;

    public ?NovatedLeaseFinancialAnalysisType $novatedLeaseFinancialAnalysis;

    public ?CompanyOrgIdResultType $orgIdResult;

    public ?YesNo $orgIdUpdated;

    public ?string $partnershipReference;

    public ?PersonNameType $personName;

    public ?string $previousName;

    public ?YesNo $primaryApplicant;

    public ?Money $propertyValue;

    public ?string $purposeOfBusinessRelationship;

    public ?ResidencyType $residency;

    public ?string $riskGrade;

    public ?Enum\Sex $sex;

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
