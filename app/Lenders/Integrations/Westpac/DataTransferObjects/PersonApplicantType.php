<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application as Models;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class PersonApplicantType extends DataTransferObject
{
    public ?string $ABN;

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

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'applicantType' => Enum\ApplicantType::Individual,
        ]));
    }

    public static function fromPerson(Models\Person $person): self
    {
        $employment = $person->currentIncome(Kinds\Income::selfEmployed());

        return new self([
            'UniqueID' => ModelStore::remember($person),
            'applicantRole' => Enum\ApplicantRole::fromNodifi(
                $person->parentParts->sortBy(function (Part $part) {
                    return $part->priority ?: 9999;
                })->first()?->kind_id
            ),
            'hasAssetsLiabilities' => YesNo::fromBooleanValue($person->hasAssetsOrLiabilities()),
            'hasFinancialAnalysis' => YesNo::No,
            'isPropertyOwner' => YesNo::fromBooleanValue($person->ownsProperty()),
            'propertyValue' => Money::make(
                $person->assets->filter->isProperty()->sum('asset_value'),
            ),
            'mortgageBalance' => Money::make(
                $person->liabilities->filter->isProperty()->sum('amount_owing')
            ),
            'verification' => VerificationType::fromPerson($person),
            'personName' => PersonNameType::fromPerson($person),
            'dateOfBirth' => $person->date_of_birth,
            'sex' => Enum\Sex::fromNodifi($person->gender),
            'driversLicence' => $person->hasDriversLicence() ? DriversLicenceType::fromPerson($person) : null,
            'maritalStatus' => MaritalStatusType::fromPerson($person),
            'dependents' => DependentsType::fromPerson($person),
            'contactDetails' => ContactDetailsType::fromPerson($person),
            'currentOccupation' => $employment?->lender?->westpac->currentOccupation ?: $employment?->job_title,
            'industry' => $employment?->lender?->westpac?->industry?->asEmployment(),
            'employments' => EmploymentsType::fromPerson($person),
            'partnershipReference' => self::resolvePartnershipReference($person),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(array_merge(parent::toArray(), [
            'PropertyValue' => $this->propertyValue->toInteger(),
            'MortgageBalance' => $this->mortgageBalance->toInteger(),
            'DateOfBirth' => $this->dateOfBirth?->format('j/n/Y'),
            'CurrentIndustryStartDate' => $this->currentIndustryStartDate?->format('j/n/Y'),
        ]), except: [
            'verification',
            'personName',
            'driversLicence',
            'maritalStatus',
        ]));
    }

    private static function resolvePartnershipReference(Person $person): ?string
    {
        $business = $person->parentParts?->filter(function (Models\Part $part) {
            return Kinds\Part::tryFrom($part->kind_id)?->equals(Kinds\Part::partner());
        })->first()?->parent;

        if (! $business) {
            return null;
        }

        return ModelStore::remember($business);
    }
}
