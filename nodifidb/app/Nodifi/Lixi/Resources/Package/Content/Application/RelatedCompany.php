<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AbnStatus;
use App\Nodifi\Lixi\Enum\AcnStatus;
use App\Nodifi\Lixi\Enum\BusinessStructureFull;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\TrusteeType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RelatedCompany extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?AbnStatus $ABNStatus;

    public ?AcnStatus $ACNStatus;

    public ?BusinessStructureFull $businessStructure;

    public ?Contact $contact;

    public ?CountryCode $registeredInCountry;

    public ?DateTimeImmutable $ABNActiveFrom;

    public ?DateTimeImmutable $ABNLookupDate;

    public ?DateTimeImmutable $ACNActiveFrom;

    public ?DateTimeImmutable $ACNLookupDate;

    public ?DateTimeImmutable $GSTRegisteredDate;

    public ?DateTimeImmutable $dateRegistered;

    public ?TrusteeType $trusteeType;

    public ?YesNo $ABNVerified;

    public ?YesNo $businessNameSameAsCompanyName;

    public ?YesNo $registeredForGST;

    public ?int $numberOfPartners;

    public ?string $ABN;

    public ?string $ACN;

    public ?string $AFSLNumber;

    public ?string $CRMReferenceNumber;

    public ?string $LOSReferenceNumber;

    public ?string $TPBNumber;

    public ?string $businessName;

    public ?string $companyName;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Partner[]|null */
    public ?array $partner;

    public function __construct(array $parameters = [])
    {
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
}
