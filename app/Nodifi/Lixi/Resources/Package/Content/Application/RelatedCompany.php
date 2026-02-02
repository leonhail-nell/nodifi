<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Enum\Kinds;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AbnStatus;
use App\Nodifi\Lixi\Enum\AcnStatus;
use App\Nodifi\Lixi\Enum\BusinessStructureFull;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\TrusteeType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Trustee;
use Carbon\CarbonInterface;

class RelatedCompany extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $ABN;

    public ?CarbonInterface $ABNActiveFrom;

    public ?CarbonInterface $ABNLookupDate;

    public ?AbnStatus $ABNStatus;

    public ?YesNo $ABNVerified;

    public ?string $ACN;

    public ?CarbonInterface $ACNActiveFrom;

    public ?CarbonInterface $ACNLookupDate;

    public ?AcnStatus $ACNStatus;

    public ?string $AFSLNumber;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\BeneficialOwner[]|null */
    public ?array $beneficialOwner;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Beneficiary[]|null */
    public ?array $beneficiary;

    public ?string $businessName;

    public ?YesNo $businessNameSameAsCompanyName;

    public ?BusinessStructureFull $businessStructure;

    public ?string $companyName;

    public ?Contact $contact;

    public ?string $CRMReferenceNumber;

    public ?CarbonInterface $dateRegistered;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Director[]|null */
    public ?array $director;

    public ?CarbonInterface $GSTRegisteredDate;

    public ?string $LOSReferenceNumber;

    public ?int $numberOfBeneficiaries;

    public ?int $numberOfDirectors;

    public ?int $numberOfPartners;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Partner[]|null */
    public ?array $partner;

    public ?YesNo $registeredForGST;

    public ?CountryCode $registeredInCountry;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Shareholder[]|null */
    public ?array $shareholder;

    public ?Trustee $trustee;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Trustee[]|null */
    public ?array $trustees;

    public ?string $TPBNumber;

    public ?TrusteeType $trusteeType;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'ABNActiveFrom' => $this->parseDate(data_get($parameters, 'ABNActiveFrom')),
            'ABNLookupDate' => $this->parseDate(data_get($parameters, 'ABNLookupDate')),
            'ABNStatus' => AbnStatus::tryFrom(data_get($parameters, 'ABNStatus')),
            'ABNVerified' => YesNo::tryFrom(data_get($parameters, 'ABNVerified')),
            'ACNActiveFrom' => $this->parseDate(data_get($parameters, 'ACNActiveFrom')),
            'ACNLookupDate' => $this->parseDate(data_get($parameters, 'ACNLookupDate')),
            'ACNStatus' => AcnStatus::tryFrom(data_get($parameters, 'ACNStatus')),
            'GSTRegisteredDate' => $this->parseDate(data_get($parameters, 'GSTRegisteredDate')),
            'businessNameSameAsCompanyName' => YesNo::tryFrom(data_get($parameters, 'businessNameSameAsCompanyName')),
            'businessStructure' => BusinessStructureFull::tryFrom(data_get($parameters, 'businessStructure')),
            'dateRegistered' => $this->parseDate(data_get($parameters, 'dateRegistered')),
            'registeredForGST' => YesNo::tryFrom(data_get($parameters, 'registeredForGST')),
            'registeredInCountry' => CountryCode::tryFrom(data_get($parameters, 'registeredInCountry')),
            'trusteeType' => TrusteeType::tryFrom(data_get($parameters, 'trusteeType')),
        ]));
    }

    public function toNodifi(): array
    {
        return [
            'kind_id' => ! empty($this->trustee)
                ? Kinds\Business::trust()->value
                : Kinds\Business::company()->value,
            'external_reference' => trim($this->CRMReferenceNumber ?: '') ?: null,
            'abn_number' => $this->ABN,
            'acn_number' => $this->ACN,
            'date_registered_abn' => $this->ABNActiveFrom?->toDateString(),
            'date_registered_gst' => $this->GSTRegisteredDate?->toDateString(),
            'business_legal_name' => $this->companyName,
            'registered_business_name' => $this->businessName,
            'business_phone_number' => $this->contact?->officePhone?->number,
        ];
    }

    /**
     * Convert sole trader data to Person model attributes.
     *
     * @return array<string, mixed>
     */
    public function toNodifiAsPerson(): array
    {
        return [
            'is_sole_trader' => true,
            'abn' => $this->ABN,
            'abn_registration_date' => $this->ABNActiveFrom?->toDateString(),
            'gst_registration_date' => $this->GSTRegisteredDate?->toDateString(),
        ];
    }

    /**
     * Determine if this RelatedCompany represents a sole trader.
     */
    public function isSoleTrader(): bool
    {
        return $this->businessStructure?->isSoleTrader() ?: false;
    }

    /**
     * Get the address reference for linking to the Company.
     */
    public function getAddressReference(): ?string
    {
        if (is_null($this->contact)) {
            return null;
        }

        return $this->contact->x_Address ?? $this->contact->x_RegisteredAddress;
    }
}
