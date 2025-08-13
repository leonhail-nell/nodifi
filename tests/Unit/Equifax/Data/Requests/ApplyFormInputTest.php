<?php

declare(strict_types=1);

use App\Enums\AuState;
use App\Equifax\Data\Requests\AddressFormInput;
use App\Equifax\Data\Requests\ApplyFormInput;
use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\CommercialAccountTypeCode;
use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\FormRequest\CountryCodeType;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ReportMethod;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Enums\State;
use App\Equifax\Enums\StreetType;
use App\Equifax\Requests\ApplicationApplyRequest;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Business;
use App\Nodifi\Enum\Values\LoanType;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Equifax');

it('creates the standardised form input structure from an application request', function () {
    $application = Application::factory()
        ->withLoan([
            'actual_required_loan_amount' => 1500,
        ])->create();

    $input = ApplyFormInput::fromApplicationApplyRequestAndAddresses(
        application: $application,
        request: new ApplicationApplyRequest([
            'firstName' => 'John',
            'middleName' => 'A',
            'lastName' => 'Smith',
            'dateOfBirth' => '1990-01-01',
            'driversLicenceNumber' => '123456789',
            'gender' => 'male',
            'permissionType' => PermissionType::Consumer->value,
            'scorecardId' => [InterfaceScoreCard::Comprehensive->value],
            'creditFileConsent' => true,
            'consumerCommercialConsent' => false,
            'reportMethod' => ReportMethod::PersonalDetails->value,
        ]),
        currentAddress: null,
        previousAddress: null
    );

    expect($input)
        ->fileNumber->toBeNull()
        ->firstName->toBe('John')
        ->middleName->toBe('A')
        ->lastName->toBe('Smith')
        ->dateOfBirth->toBe('1990-01-01')
        ->driversLicenceNumber->toBe('123456789')
        ->scorecards->toBe([InterfaceScoreCard::Comprehensive->value])
        ->permissionType->toBe(PermissionType::Consumer)
        ->consentAndReport->toBe([ConsentAndReport::Default->value])
        ->enquiryAmount->toBe(1500)
        ->reportMethod->toBe(ReportMethod::PersonalDetails);
});

it('creates the standardised form input structure from an Equifax apply form request', function () {
    $input = ApplyFormInput::fromEquifaxApplyFormRequest(new FakeEquifaxApplyRequest());

    expect($input)
        ->fileNumber->toBeNull()
        ->firstName->toBe('Anne')
        ->middleName->toBe('Smith')
        ->lastName->toBe('Hunt')
        ->dateOfBirth->toBe('1970-01-26')
        ->driversLicenceNumber->toBe('758811G')
        ->employerName->toBe('DATA FISH PTY LTD')
        ->scorecards->toBe([\App\Equifax\Enums\InterfaceScoreCard::Comprehensive->value])
        ->permissionType->toBe(\App\Equifax\Enums\FormRequest\PermissionType::Consumer)
        ->consentAndReport->toBe([\App\Equifax\Enums\ConsentAndReport::Default->value])
        ->enquiryAmount->toBe(1500)
        ->reportMethod->toBe(\App\Equifax\Enums\FormRequest\ReportMethod::PersonalDetails)
        ->accountCode->toBe(\App\Equifax\Enums\ConsumerAccountTypeCode::BuyNowPayLaterFacility)
        ->and($input->currentAddress)
        ->unitNumber->toBe('12')
        ->streetNumber->toBe('4')
        ->streetName->toBe('Hunstman')
        ->streetType->toBe(StreetType::Centre)
        ->suburb->toBe('Pyrmont')
        ->state->toBe(State::NewSouthWales)
        ->postcode->toBe('2011')
        ->countryCode->toBe(CountryCodeType::Australia)
        ->addressType->toBe(AddressType::Current)
        ->and($input->previousAddress)
        ->unitNumber->toBe('1')
        ->streetNumber->toBe('85')
        ->streetName->toBe('Walker')
        ->streetType->toBe(StreetType::Access)
        ->suburb->toBe('Ultimo')
        ->state->toBe(State::NewSouthWales)
        ->postcode->toBe('2031')
        ->countryCode->toBe(CountryCodeType::Australia)
        ->addressType->toBe(AddressType::Previous);
});

it('always set the account type code into lending proposal if commercial apply', function () {
    $application = Application::factory()
        ->withLoan([
            'kind_id' => Business::company()->value,
            'loan_type' => LoanType::unsecured(),
        ])->create();

    $input = ApplyFormInput::fromApplicationApplyRequestAndAddresses(
        application: $application,
        request: new ApplicationApplyRequest([
            'firstName' => 'John',
            'middleName' => 'A',
            'lastName' => 'Smith',
            'dateOfBirth' => '1990-01-01',
            'driversLicenceNumber' => '123456789',
            'gender' => 'male',
            'permissionType' => PermissionType::Commercial->value,
            'scorecardId' => [InterfaceScoreCard::Comprehensive->value],
            'creditFileConsent' => true,
            'consumerCommercialConsent' => false,
            'reportMethod' => ReportMethod::PersonalDetails->value,
        ]),
        currentAddress: null,
        previousAddress: null
    );

    expect($input)->accountCode->toBe(CommercialAccountTypeCode::LendingProposal);
});

it('adds previous address to the input structure', function () {
    $application = Application::factory()
        ->withLoan([
            'kind_id' => Business::company()->value,
            'loan_type' => LoanType::unsecured(),
        ])->create();

    $previousAddress = Address::factory()->create([
        'street_number' => '2A',
        'street_name' => 'Main',
        'street_type' => 'Street',
        'suburb' => 'Springfield',
        'state' => AuState::NSW->value,
        'postcode' => '2000',
    ]);

    $input = ApplyFormInput::fromApplicationApplyRequestAndAddresses(
        application: $application,
        request: new ApplicationApplyRequest([
            'firstName' => 'John',
            'middleName' => 'A',
            'lastName' => 'Smith',
            'dateOfBirth' => '1990-01-01',
            'driversLicenceNumber' => '123456789',
            'gender' => 'male',
            'permissionType' => PermissionType::Commercial->value,
            'scorecardId' => [InterfaceScoreCard::Comprehensive->value],
            'creditFileConsent' => true,
            'consumerCommercialConsent' => false,
            'reportMethod' => ReportMethod::PersonalDetails->value,
        ]),
        currentAddress: null,
        previousAddress: $previousAddress
    );

    expect($input)->previousAddress->toBeInstanceOf(AddressFormInput::class)
        ->previousAddress->unitNumber->toBeNull()
        ->previousAddress->streetNumber->toBe('2A')
        ->previousAddress->streetName->toBe('Main')
        ->previousAddress->streetType->toBe(StreetType::Street)
        ->previousAddress->suburb->toBe('Springfield')
        ->previousAddress->state->toBe(State::NewSouthWales)
        ->previousAddress->postcode->toBe('2000')
        ->previousAddress->countryCode->toBe(CountryCodeType::Australia)
        ->previousAddress->addressType->toBe(AddressType::Previous);
});

it("sanitizes applicant's drivers license", function (
    ?string $driversLicenceNumber,
    ?string $expected,
) {
    $application = Application::factory()
        ->withLoan([
            'actual_required_loan_amount' => 1500,
        ])->create();

    $input = ApplyFormInput::fromApplicationApplyRequestAndAddresses(
        application: $application,
        request: new ApplicationApplyRequest([
            'firstName' => 'John',
            'middleName' => 'A',
            'lastName' => 'Smith',
            'dateOfBirth' => '1990-01-01',
            'driversLicenceNumber' => $driversLicenceNumber,
            'gender' => 'male',
            'permissionType' => PermissionType::Consumer->value,
            'scorecardId' => [InterfaceScoreCard::Comprehensive->value],
            'creditFileConsent' => true,
            'consumerCommercialConsent' => false,
            'reportMethod' => ReportMethod::PersonalDetails->value,
        ]),
        currentAddress: null,
        previousAddress: null
    );
    expect($input->driversLicenceNumber)->toBe($expected);
})->with([
    'Valid input' => ['123456', '123456'],
    'Contains extra spaces' => [' 1 2 3456', '123456'],
    'Null' => [null, null],
    'Empty String' => ['', null],
]);
