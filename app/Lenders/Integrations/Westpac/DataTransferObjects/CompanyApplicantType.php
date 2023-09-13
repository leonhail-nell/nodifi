<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Lenders\Integrations\Westpac\Enum\ApplicantRole;
use App\Lenders\Integrations\Westpac\Enum\ApplicantType;
use App\Models\Application\Business;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;

final class CompanyApplicantType extends DataTransferObject
{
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

    public ?YesNo $hasAssetsLiabilities;

    public ?YesNo $hasFinancialAnalysis;

    public ?Enum\Industry $industry;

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

    public ?string $placeOfRegistration;

    public ?YesNo $primaryApplicant;

    public ?Money $propertyValue;

    public ?string $purposeOfBusinessRelationship;

    public ?string $riskGrade;

    public ?string $sourceOfFund;

    public ?string $sourceOfWealth;

    public ?string $trustName;

    public ?VerificationType $verification;

    public static function fromBusiness(Business $business): self
    {
        return new self([
            'UniqueID' => ModelStore::remember($business),
            'applicantRole' => ApplicantRole::fromNodifi(
                $business->parentParts->firstWhere('priority', 1)?->kind_id,
            ),
            'applicantType' => ApplicantType::Company,
            'company' => CompanyTypeType::fromBusiness($business),
            'companyName' => CompanyNameType::fromBusiness($business),
            'companyNumber' => CompanyNumberType::fromBusiness($business),
            'contactDetails' => ContactDetailsType::fromBusiness($business),
            'contactName' => $business->application->getPrimaryPerson()->name(),
            'contactJobPosition' => $business->application->getPrimaryPerson()->parentParts->first()->kind->name,
            'directors' => DirectorsType::fromBusiness($business),
            'hasAssetsLiabilities' => YesNo::No,
            'hasFinancialAnalysis' => YesNo::No,
            'industry' => $business->lender->westpac->industry,
            'natureOfBusiness' => $business->nature_of_business,
            'ApraRegulated' => YesNo::No,
            'verification' => VerificationType::fromBusiness($business),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
