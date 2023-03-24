<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Illuminate\Support\Str;
use League\ISO3166\ISO3166;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BusinessOverview extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?Address $registeredOffice;

    public ?Address $principalPlaceOfBusiness;

    public ?Address $mailingAddress;

    public string $abrAddress;

    public string $website;

    public string $email;

    public string $duns;

    public ?CarbonInterface $dateOfEstablishment;

    public string $countryOfEstablishment;

    public string $typeOfCompany;

    public string $companySubclass;

    public string $typeOfNonProfit;

    public string $phone;

    public string $parentCompany;

    public string $lineOfBusiness;

    public string $sicCode;

    public string $gstStatus;

    public string $abnLastUpdated;

    public string $typeOfTrust;

    public string $typeOfDistribution;

    public string $legalBusinessNameOnAbr;

    public string $legalBusinessName;

    public string $companyNumber;

    public string $companyNumberStatus;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'countryOfEstablishment' => Str::of(data_get($parameters, 'countryOfEstablishment', ''))->toCountryCode(ISO3166::KEY_ALPHA2)->toString(),
            'dateOfEstablishment' => $this->parseDate(data_get($parameters, 'dateOfEstablishment'), 'd-m-Y'),
            'registeredOffice' => data_get($parameters, 'registeredOffice', '') ?: null,
            'mailingAddress' => data_get($parameters, 'mailingAddress', '') ?: null,
            'principalPlaceOfBusiness' => data_get($parameters, 'principalPlaceOfBusiness', '') ?: null,
            'duns' => (string) data_get($parameters, 'duns', ''),
            'abrAddress' => data_get($parameters, 'abrAddress', '') ?: '',
        ] + $parameters);
    }
}
