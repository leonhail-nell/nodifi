<?php

declare(strict_types=1);

namespace Tests\Fakes\Equifax;

use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\CountryCodeType;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Equifax\Enums\Gender;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Enums\State;
use App\Equifax\Enums\StreetType;
use App\Equifax\Requests\ScoreSeekerFormRequest;

class FakeScoreSeekerRequest extends ScoreSeekerFormRequest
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
                    'streetType' => StreetType::Centre->value,
                    'suburb' => 'Pyrmont',
                    'state' => State::NewSouthWales->value,
                    'postcode' => '2011',
                    'countryCode' => CountryCodeType::Australia->value,
                    'type' => AddressType::Current->value,
                ],
                'previousAddress' => [
                    'unitNumber' => '1',
                    'streetNumber' => '85',
                    'streetName' => 'Walker',
                    'streetType' => StreetType::Access->value,
                    'suburb' => 'Ultimo',
                    'state' => State::NewSouthWales->value,
                    'postcode' => '2031',
                    'countryCode' => CountryCodeType::Australia->value,
                    'type' => AddressType::Previous->value,
                ],
                'driversLicenceNumber' => '758811G',
                'gender' => Gender::Male->value,
                'dateOfBirth' => '1970-01-26',
                'employerName' => 'DATA FISH PTY LTD',
                'permissionType' => PermissionType::ConsumerCommercial->value,
                'scorecardId' => [
                    InterfaceScoreCard::Comprehensive->value,
                ],
                'reportType' => ScoreSeekerReportType::Behavioural->value,
                'fileNumber' => 'SBehRef01',
                'accountTypeCode' => ConsumerAccountTypeCode::BuyNowPayLaterFacility->value,
                'enquiryAmount' => '1500',
                'userId' => '1',
                'fullCurrentAddress' => '12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011',
                'operatorId' => '1',
                'operatorName' => 'testing.admin',
            ], $attributes));

        $this->setMethod('POST');
    }
}
