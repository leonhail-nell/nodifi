<?php

declare(strict_types=1);

namespace Tests\Fakes\Equifax;

use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\CountryCodeType;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ReportMethod;
use App\Equifax\Enums\Gender;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Requests\EquifaxApplyFormRequest;

class FakeEquifaxApplyRequest extends EquifaxApplyFormRequest
{
    public function __construct(array $attributes = [])
    {
        parent::__construct(
            request: array_merge([
                'familyName' => 'Hunt',
                'firstGivenName' => 'Anne',
                'otherGivenName' => 'Smith',
                'currentAddress' => [
                    'unitNumber' => '12',
                    'streetNumber' => '4',
                    'streetName' => 'Hunstman',
                    'streetType' => 'CTR',
                    'suburb' => 'Pyrmont',
                    'state' => 'NSW',
                    'postcode' => '2011',
                    'countryCode' => CountryCodeType::Australia->value,
                    'type' => AddressType::Current->value,
                    'placeId' => '12ADFSE',
                ],
                'previousAddress' => [
                    'unitNumber' => '1',
                    'streetNumber' => '85',
                    'streetName' => 'Walker',
                    'streetType' => 'ACCS',
                    'suburb' => 'Ultimo',
                    'state' => 'NSW',
                    'postcode' => '2031',
                    'countryCode' => CountryCodeType::Australia->value,
                    'type' => AddressType::Previous->value,
                ],
                'driversLicenceNumber' => '758811G',
                'gender' => Gender::Male->value,
                'dateOfBirth' => '1970-01-26',
                'employerName' => 'DATA FISH PTY LTD',
                'scorecardId' => [
                    InterfaceScoreCard::Comprehensive->value,
                ],
                'consentAndReport' => [
                    ConsentAndReport::Default->value,
                ],
                'fileNumber' => null,
                'accountTypeCode' => ConsumerAccountTypeCode::BuyNowPayLaterFacility->value,
                'enquiryAmount' => 1500,
                'permissionType' => PermissionType::Consumer->value,
                'userId' => '1',
                'reportMethod' => ReportMethod::PersonalDetails->value,
            ], $attributes));

        $this->setMethod('POST');
    }
}
