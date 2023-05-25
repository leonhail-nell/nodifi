<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;

final class CompanyApplicantType extends DataTransferObject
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

    public ?CompanyTypeType $company;

    public ?string $connectionID;

    public ?ContactDetailsType $contactDetails;

    public ?string $contactJobPosition;

    public ?string $contactName;

    public ?CreditBureauCheckType $creditBureauCheck;

    public ?DirectorsType $directors;

    public ?DirectorsNamesType $directorsNames;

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

    public ?string $officeHolders;

    public ?CompanyOrgIdResultType $orgIdResult;

    public ?Enum\YesNo $orgIdUpdated;

    public ?string $orgRegisteredForGST;

    public ?string $partnershipReference;

    public ?string $placeOfRegistration;

    public ?Enum\YesNo $primaryApplicant;

    public ?Money $propertyValue;

    public ?string $purposeOfBusinessRelationship;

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
