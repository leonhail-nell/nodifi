<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class BusinessOverview extends DataTransferObject
{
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
}
