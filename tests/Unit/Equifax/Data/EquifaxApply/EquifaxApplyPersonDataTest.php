<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\EquifaxApplyPersonData;
use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\CountryCodeType;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ReportMethod;
use App\Equifax\Enums\Gender;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Models\Application\EquifaxReport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax');

it('maps correctly to old snapshot from equifax report', function () {
    $equifaxReport = EquifaxReport::factory()->create([
        'id' => '892612274473336832',
        'user_id' => '1',
        'form_request' => [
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
            'accountTypeCode' => ConsumerAccountTypeCode::BuyNowPayLaterFacility->value,
            'enquiryAmount' => 1500,
            'permissionType' => PermissionType::Consumer->value,
            'reportMethod' => ReportMethod::PersonalDetails->value,
        ],
    ]);

    expect(EquifaxApplyPersonData::fromEquifaxReport($equifaxReport))
        ->toMatchSnapshot();
});
