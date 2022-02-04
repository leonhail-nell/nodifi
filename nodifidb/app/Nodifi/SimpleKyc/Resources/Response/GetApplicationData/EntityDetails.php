<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EntityDetails extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $legalBusinessName;

    public string $entityType;

    public string $companyNumber;

    public string $companyNumberStatus;

    public string $businessNumber;

    public string $businessNumberStatus;

    public string $arbn;

    public string $registeredOffice;

    public string $principalPlaceOfBusiness;

    public string $mailingAddress;

    public string $registeredLocation;

    public string $abrAddress;

    public string $website;

    public string $email;

    public string $previousStateOfNumber;

    public string $previousStateOfRegistration;

    public string $duns;

    public ?CarbonInterface $dateOfEstablishment;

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

    public ?CarbonInterface $abnLastUpdated;

    public ?CarbonInterface $nextReviewDate;

    public ?CarbonInterface $dateDeRegistered;

    public string $typeOfTrust;

    public string $typeOfDistribution;

    public string $legalBusinessNameOnAbr;

    public function __construct(array $parameters)
    {
        $parameters['dateOfEstablishment'] = $this->parseDate(data_get($parameters, 'dateOfEstablishment'), 'd-m-Y');
        $parameters['abnLastUpdated'] = $this->parseDate(data_get($parameters, 'abnLastUpdated'), 'd-m-Y');
        $parameters['nextReviewDate'] = $this->parseDate(data_get($parameters, 'nextReviewDate'), 'd M Y');
        $parameters['dateDeRegistered'] = $this->parseDate(data_get($parameters, 'dateDeRegistered'), 'd M Y');

        parent::__construct($parameters);
    }
}
