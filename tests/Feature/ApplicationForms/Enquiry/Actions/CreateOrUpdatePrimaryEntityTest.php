<?php

declare(strict_types=1);

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateBusinessData;
use App\ApplicationForms\Enquiry\Actions\CreateOrUpdatePrimaryEntity;
use App\ApplicationForms\Enquiry\Requests\CreatePrimaryEntityRequest;
use App\ApplicationForms\Enquiry\Requests\UpdatePrimaryEntityRequest;
use App\Enums\CommercialLending\AnzsicCode;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Enums\TrustType;
use App\Enums\YesNo;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\State;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\ValidationException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->action = app(CreateOrUpdatePrimaryEntity::class);
});

describe(CreateOrUpdatePrimaryEntity::class, function () {
    it('creates a primary borrower business', function () {
        $application = Application::factory()->withLoan()->create();

        $request = UpdatePrimaryEntityRequest::create('/', parameters: [
            'industry' => AnzsicDescription::AdultCommunityAndOtherEducationNec->value,
            'abn' => '49109875756',
            'acn' => '000250000',
            'legalEntityName' => 'Gilly Incorporated',
            'businessName' => 'Gilly Inc',
            'website' => 'www.gilly.com',
            'abnRegistrationDate' => '2020-06-25',
            'gstRegistrationDate' => '2020-06-25',
            'businessNotes' => 'This is my main company yo',
            'address' => [
                'streetNumber' => '123',
                'streetName' => 'Fake',
                'streetType' => 'Street',
                'suburb' => 'Springfield',
                'postcode' => '0000',
                'state' => State::southAustralia()->value,
                'country' => Country::australia()->value,
            ],
        ]);

        $this->action->__invoke(
            businessData: UpdateBusinessData::fromUpdateBusinessRequest($request),
            addressData: UpdateAddressData::fromUpdateAddressRequest($request),
            application: $application
        );

        expect($application->refresh()->primaryBusiness())
            ->toBeInstanceOf(Business::class)
            ->abn_number->toBe('49109875756')
            ->acn_number->toBe('000250000')
            ->date_registered_abn->timestamp->toBe(Date::parse('2020-06-25')->timestamp)
            ->date_registered_gst->timestamp->toBe(Date::parse('2020-06-25')->timestamp)
            ->business_legal_name->toBe('Gilly Incorporated')
            ->registered_business_name->toBe('Gilly Inc')
            ->anzsic_code->toBe(AnzsicDescription::AdultCommunityAndOtherEducationNec->toCode())
            ->website->toBe('www.gilly.com')
            ->notes->toBe('This is my main company yo')
            ->addresses->toHaveCount(1)
            ->current_address->street_number->toBe('123')
            ->current_address->street_name->toBe('Fake')
            ->current_address->street_type->toBe('Street')
            ->current_address->suburb->toBe('Springfield')
            ->current_address->postcode->toBe('0000')
            ->current_address->state->toBe(State::southAustralia()->value)
            ->current_address->country->toBe(Country::australia()->value);
    });

    it('updates an existing primary borrower business', function () {
        $application = Application::factory()->withLoan()->create();

        $application->businesses()->save(
            $primary = Business::factory()->primaryCompanyBusiness()->withAddress()->create(),
        );

        $request = UpdatePrimaryEntityRequest::create('/', parameters: [
            'industry' => AnzsicDescription::AdultCommunityAndOtherEducationNec->value,
            'abn' => '49109875756',
            'acn' => '000250000',
            'legalEntityName' => 'Gilly Incorporated',
            'businessName' => 'Gilly Inc',
            'website' => 'www.gilly.com',
            'abnRegistrationDate' => '2020-06-25',
            'gstRegistrationDate' => '2020-06-25',
            'businessNotes' => 'This is my main company yo',
            'address' => [
                'streetNumber' => '123',
                'streetName' => 'Fake',
                'streetType' => 'Street',
                'suburb' => 'Springfield',
                'postcode' => '0000',
                'state' => State::southAustralia()->value,
                'country' => Country::australia()->value,
            ],
        ]);

        $this->action->__invoke(
            businessData: UpdateBusinessData::fromUpdateBusinessRequest($request),
            addressData: UpdateAddressData::fromUpdateAddressRequest($request),
            application: $application,
            business: $primary
        );

        expect($application->refresh()->primaryBusiness())
            ->toBeInstanceOf(Business::class)
            ->business_legal_name->toBe('Gilly Incorporated')
            ->registered_business_name->toBe('Gilly Inc')
            ->abn_number->toBe('49109875756')
            ->acn_number->toBe('000250000')
            ->date_registered_abn->timestamp->toBe(Date::parse('2020-06-25')->timestamp)
            ->date_registered_gst->timestamp->toBe(Date::parse('2020-06-25')->timestamp)
            ->anzsic_code->toBe(AnzsicCode::Code8219)
            ->website->toBe('www.gilly.com')
            ->notes->toBe('This is my main company yo')
            ->addresses->toHaveCount(1)
            ->current_address->street_number->toBe('123')
            ->current_address->street_name->toBe('Fake')
            ->current_address->street_type->toBe('Street')
            ->current_address->suburb->toBe('Springfield')
            ->current_address->postcode->toBe('0000')
            ->current_address->state->toBe(State::southAustralia()->value)
            ->current_address->country->toBe(Country::australia()->value);
    });

    it('throws an error if an existing business is not associated to the provided application', function () {
        $application = Application::factory()->withLoan()->create();

        $myOtherBusiness = Business::factory()->create();

        $request = UpdatePrimaryEntityRequest::create('/', parameters: [
            'entityType' => BusinessKind::company()->value,
        ]);

        expect($application)
            ->businesses
            ->toBeEmpty();

        $this->action->__invoke(
            businessData: UpdateBusinessData::fromUpdateBusinessRequest($request),
            addressData: UpdateAddressData::fromUpdateAddressRequest($request),
            application: $application,
            business: $myOtherBusiness
        );
    })->throws(ApplicationException::class, exceptionCode: 8);

    it('does not allow you to create multiple primary borrowers', function () {
        $application = Application::factory()->withLoan()->create();

        $application->businesses()->save(
            Business::factory()->primaryCompanyBusiness()->withAddress()->create(),
        );

        $request = UpdatePrimaryEntityRequest::create('/', parameters: [
            'entityType' => BusinessKind::company()->value,
        ]);

        $this->action->__invoke(
            businessData: UpdateBusinessData::fromUpdateBusinessRequest($request),
            addressData: UpdateAddressData::fromUpdateAddressRequest($request),
            application: $application
        );
    })->throws(ValidationException::class);

    it('adds primary applicant part if existing business is used', function () {
        $application = Application::factory()->withLoan()->create();

        $application->businesses()->save(
            Business::factory()->withAddress()->create(),
        );

        $application->businesses()->save(
            $business = Business::factory()->create()
        );

        $request = UpdatePrimaryEntityRequest::create('/', parameters: [
            'entityType' => BusinessKind::company()->value,
        ]);

        $this->action->__invoke(
            businessData: UpdateBusinessData::fromUpdateBusinessRequest($request),
            addressData: UpdateAddressData::fromUpdateAddressRequest($request),
            application: $application,
            business: $business
        );

        expect($business->refresh()->isPrimaryBusiness())->toBeTrue();
    });

    it('adds primary borrower as a trust if kindId specified', function () {
        $application = Application::factory()->withLoan()->create();

        $application->businesses()->save(
            Business::factory()->withAddress()->create(),
        );

        $application->businesses()->save(
            $business = Business::factory()->create()
        );

        $request = UpdatePrimaryEntityRequest::create('/', parameters: [
            'entityType' => BusinessKind::company()->value,
            'kindId' => Kinds\Business::trust()->value,
            'trustType' => TrustType::UnitTrust->value,
        ]);

        $this->action->__invoke(
            businessData: UpdateBusinessData::fromUpdateBusinessRequest($request),
            addressData: UpdateAddressData::fromUpdateAddressRequest($request),
            application: $application,
            business: $business,
            kindId: Kinds\Business::trust()->value,
        );

        expect($business->refresh()->isPrimaryBusiness())->toBeTrue();
        expect($business->refresh()->kind_id)->toBe(Kinds\Business::trust()->value);
        expect($business->refresh()->trust_type->value)->toBe(TrustType::UnitTrust->value);
    });

    it('sets the loan kind when creating the primary borrower', function (
        Kinds\Business $businessKind,
        Kinds\Loan $expectedLoanKind,
        ApplicationType $expectedApplicationType,
    ) {
        $application = Application::factory()->withLoan([
            'kind_id' => (string) Kinds\Loan::individual(),
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])->create();

        $request = CreatePrimaryEntityRequest::create('/', parameters: [
            'entityType' => (string) $businessKind,
        ]);

        $this->action->__invoke(
            businessData: UpdateBusinessData::fromCreateBusinessRequest($request),
            addressData: UpdateAddressData::fromUpdateAddressRequest($request),
            application: $application,
        );

        expect($application->refresh()->primaryBusiness()->kind_id)->toBe((string) $businessKind);
        expect($application->loan->kind_id)->toBe((string) $expectedLoanKind);
        expect($application->type->value)->toEqual($expectedApplicationType);
    })->with([
        'Company' => [
            fn () => Kinds\Business::company(),
            fn () => Kinds\Loan::company(),
            fn () => ApplicationType::commercialCompany(),
        ],
        'Trust' => [
            fn () => Kinds\Business::trust(),
            fn () => Kinds\Loan::trust(),
            // A trust application type cannot be resolved from the primary
            // business alone, but we default to a company trustee.
            fn () => ApplicationType::commercialTrustCompanyTrustee(),
        ],
        'Partnership' => [
            fn () => Kinds\Business::partnership(),
            fn () => Kinds\Loan::partnership(),
            fn () => ApplicationType::commercialPartnership(),
        ],
    ]);
});
