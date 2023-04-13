<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Illuminate\Support\Str;
use League\ISO3166\ISO3166;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EntityDetails extends FlexibleDataTransferObject
{
    public string $legalBusinessName;

    public string $entityType;

    public string $companyNumber;

    public string $companyNumberStatus;

    public string $businessNumber;

    public string $businessNumberStatus;

    public string $arbn;

    public ?Address $registeredOffice;

    public ?Address $principalPlaceOfBusiness;

    public ?Address $mailingAddress;

    public ?Address $registeredLocation;

    public string $abrAddress;

    public string $website;

    public string $email;

    public string $previousStateOfNumber;

    public string $previousStateOfRegistration;

    public string $duns;

    public string $dateOfEstablishment;

    public string $countryOfEstablishment;

    public string $typeOfCompany;

    public string $companyClass;

    public string $companySubclass;

    public string $typeOfNonProfit;

    public string $phone;

    public string $parentCompany;

    public string $lineOfBusiness;

    public string $sicCode;

    public string $gstStatus;

    public string $abnLastUpdated;

    public string $nextReviewDate;

    public string $dateDeRegistered;

    public string $typeOfTrust;

    public string $typeOfDistribution;

    public string $legalBusinessNameOnAbr;

    public function __construct($parameters)
    {
        parent::__construct([
            'countryOfEstablishment' => Str::of(data_get($parameters, 'countryOfEstablishment', ''))->toCountryCode(ISO3166::KEY_ALPHA2)->toString(),
            'abrAddress' => data_get($parameters, 'abrAddress', '') ?: '',
            'registeredOffice' => data_get($parameters, 'registeredOffice', '') ?: null,
            'mailingAddress' => data_get($parameters, 'mailingAddress', '') ?: null,
            'principalPlaceOfBusiness' => data_get($parameters, 'principalPlaceOfBusiness', '') ?: null,
            'registeredLocation' => data_get($parameters, 'registeredOffice', '') ?: null,
            'duns' => (string) data_get($parameters, 'duns', ''),
        ] + $parameters);
    }

    public function sanitisedAbn(): string
    {
        return Str::of($this->businessNumber)->squish()->toString();
    }

    public function sanitisedAcn(): string
    {
        return Str::of($this->companyNumber)->squish()->toString();
    }

    public function sanitisedLegalBusinessName(): string
    {
        return Str::of($this->legalBusinessName)
            ->squish()
            ->substr(0, 256)
            ->title()
            ->toString();
    }

    public function sanitisedLineOfBusiness(): string
    {
        return Str::of($this->lineOfBusiness)
            ->squish()
            ->substr(0, 80)
            ->toString();
    }
}
