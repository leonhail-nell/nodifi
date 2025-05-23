<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\EquifaxApplyFileData;
use App\Equifax\Data\EquifaxApply\EquifaxApplyPersonData;
use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\CountryCodeType;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ReportMethod;
use App\Equifax\Enums\Gender;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\SaloonRequests\EquifaxApplyRequest;
use App\Models\Application\EquifaxReport;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-SaloonRequest');

beforeEach(function () {
    $this->equifaxReport = EquifaxReport::factory()->create([
        'id' => '123',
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
});

it('returns the equifax apply response correctly', function () {
    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-response'),
    ]);

    $this->equifaxReport->forceFill([
        'id' => '892612274473336832',
    ])->save();

    $request = new EquifaxApplyRequest(
        EquifaxApplyPersonData::fromEquifaxReport($this->equifaxReport),
    );
    $response = $request->send();

    $this->assertTrue($response->ok());
});

it('ensures matches the equifax apply xml request', function (
    bool $isCommercial,
    InterfaceScoreCard $scorecardId,
) {
    $this->equifaxReport->update([
        'form_request' => [
            ...$this->equifaxReport->form_request,
            'consentAndReport' => [
                $isCommercial ? ConsentAndReport::ConsumerCommercial->value : ConsentAndReport::Default->value,
            ],
            'scorecardId' => [
                $scorecardId->value,
            ],
        ],
    ]);

    expect(
        new EquifaxApplyRequest(
            EquifaxApplyPersonData::fromEquifaxReport($this->equifaxReport)),
    )->body()->toMatchSnapshot();
})->with([
    'Consumer' => [
        false,
        InterfaceScoreCard::Comprehensive,
    ],
    'ConsumerCommercial' => [
        true,
        InterfaceScoreCard::Comprehensive,
    ],
]);

it('throws an error if score card id is not supported', function () {
    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-not-supported'),
    ]);

    $this->equifaxReport->forceFill([
        'form_request' => [
            ...$this->equifaxReport->form_request,
            'familyName' => 'Orlando',
            'firstGivenName' => 'Ruth',
            'otherGivenName' => 'Grace',
            'consentAndReport' => [ConsentAndReport::ConsumerCommercial->value],
            'scorecardId' => [
                InterfaceScoreCard::OneScore->value,
                InterfaceScoreCard::Negative->value,
                InterfaceScoreCard::Veda->value,
            ],
            'driversLicenceNumber' => 'DL8518',
            'dateOfBirth' => '1987-05-04',
            'gender' => Gender::Female->value,
            'previousAddress' => null,
        ],
    ])->save();

    (new EquifaxApplyRequest(
        EquifaxApplyPersonData::fromEquifaxReport($this->equifaxReport)
    ))->send()->dto();
})->throws(RequestException::class);

it('can submit to equifax apply with file number', function () {
    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-response-with-file'),
    ]);

    $this->equifaxReport->update([
        'form_request' => [
            'fileNumber' => '203220818',
            'scorecardId' => [
                InterfaceScoreCard::Comprehensive->value,
            ],
            'consentAndReport' => [
                ConsentAndReport::Default->value,
            ],
            'accountTypeCode' => ConsumerAccountTypeCode::BuyNowPayLaterFacility->value,
            'enquiryAmount' => 1500,
            'permissionType' => PermissionType::Consumer->value,
            'reportMethod' => ReportMethod::FileNumber->value,
        ],
    ]);

    $response = (new EquifaxApplyRequest(
        EquifaxApplyFileData::fromEquifaxReport($this->equifaxReport)
    ))->send();

    expect($response->dto()->equifaxId)->toBe('240403-4C258-04D2C');
});

it('throws error if file is banned', function () {
    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-response-banned-file'),
    ]);

    $this->equifaxReport->update([
        'form_request' => [
            ...$this->equifaxReport->form_request,
            'fileNumber' => '168893508',
        ],
    ]);

    (new EquifaxApplyRequest(
        EquifaxApplyFileData::fromEquifaxReport($this->equifaxReport)
    ))->send()->dto();
})->throws(RequestException::class);

it('ensures it uses the correct credentials', function (
    bool $isInternalUser,
    array $expected,
) {
    $request = new EquifaxApplyRequest(
        EquifaxApplyFileData::fromEquifaxReport($this->equifaxReport),
        $isInternalUser
    );

    expect($request->soapHeaders()['wsse:Security']['wsse:UsernameToken'])
        ->toMatchArray($expected);
})->with([
    'Internal User' => [
        true,
        [
            'wsse:Username' => 'equifaxInternalUsername',
            'wsse:Password' => 'equifaxInternalPassword',
        ],
    ],
    'External User' => [
        false,
        [
            'wsse:Username' => 'equifaxUsername',
            'wsse:Password' => 'equifaxPassword',
        ],
    ],
]);
