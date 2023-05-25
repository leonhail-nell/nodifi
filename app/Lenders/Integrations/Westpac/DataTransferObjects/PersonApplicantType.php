<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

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

    public ?Enum\YesNo $apraRegulated;

    public ?Enum\YesNo $beneficialOwner;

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

    public ?Enum\YesNo $hasAssetsLiabilities;

    public ?Enum\YesNo $hasFinancialAnalysis;

    public ?string $industry;

    public ?Enum\YesNo $insuredParty;

    public ?Enum\YesNo $isActiveGuarantor;

    public ?Enum\YesNo $isBorrowerTrustee;

    public ?Enum\YesNo $isCompanyListed;

    public ?Enum\YesNo $isDirector;

    public ?Enum\YesNo $isPropertyOwner;

    public ?MaritalStatusType $maritalStatus;

    public ?Money $mortgageBalance;

    public ?string $mothersMaidenName;

    public ?string $natureOfBusiness;

    public ?NovatedLeaseFinancialAnalysisType $novatedLeaseFinancialAnalysis;

    public ?CompanyOrgIdResultType $orgIdResult;

    public ?Enum\YesNo $orgIdUpdated;

    public ?string $partnershipReference;

    public ?PersonNameType $personName;

    public ?string $previousName;

    public ?Enum\YesNo $primaryApplicant;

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
