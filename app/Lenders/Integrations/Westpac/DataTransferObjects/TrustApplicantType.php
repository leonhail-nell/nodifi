<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Lenders\Integrations\Westpac\Enum\ApplicantRole;
use App\Lenders\Integrations\Westpac\Enum\ApplicantType;
use App\Models\Application as Models;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class TrustApplicantType extends DataTransferObject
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

    public ?CompanyOrgIdResultType $orgIdResult;

    public ?YesNo $orgIdUpdated;

    public ?string $orgRegisteredForGST;

    public ?string $partnershipReference;

    public ?YesNo $primaryApplicant;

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

    public static function fromBusiness(Models\Business $business): static
    {
        $contact = $business->application->getPrimaryPerson();

        return new self([
            'UniqueID' => ModelStore::remember($business),
            'applicantRole' => ApplicantRole::fromNodifi(
                $business->parentParts->firstWhere('priority', 1)?->kind_id
            ),
            'applicantType' => ApplicantType::fromNodifi($business->application->loan->kind_id),
            'companyName' => CompanyNameType::fromBusiness($business),
            'companyNumber' => CompanyNumberType::fromBusiness($business),
            'contactDetails' => ContactDetailsType::fromBusinessPerson($contact),
            'contactName' => $contact?->name(),
            'contactJobPosition' => $contact->parentParts->first()?->kind?->name,
            'hasAssetsLiabilities' => YesNo::fromBooleanValue(
                $business->liabilities->isNotEmpty() || $business->assets->isNotEmpty()
            ),
            'hasFinancialAnalysis' => YesNo::No,
            'natureOfBusiness' => $business->nature_of_business,
            'primaryApplicant' => YesNo::fromBooleanValue(
                $business->application->primaryBusiness()?->is($business)
            ),
            'trustees' => TrusteesType::fromBusiness($business),
            'trustName' => $business->business_legal_name,
            'trustType' => $business->lender?->westpac->trustType,
            'verification' => VerificationType::fromBusiness($business),
            'ApraRegulated' => YesNo::No,
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'applicantType',
            'companyName',
            'companyNumber',
            'contactDetails',
            'verification',
        ]);
    }
}
