<?php

declare(strict_types=1);

use App\Crm\Actions\ConfigurePartnerPortal;
use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Models\Application\Address;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Values\State;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

it('can update an individual', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');

    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup);

    $individual = Individual::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => 'King',
            'preferred_name' => 'Jonny',
            'last_name' => 'Smith',
            'email' => 'individual@example.test',
            'phone' => AustralianPhoneNumber::make('+61445786315'),
            'date_of_birth' => Date::parse('2000-05-14'),
            'residential_address_id' => Address::factory()->create([
                'street_number' => '123',
                'street_name' => 'Test',
                'street_type' => 'Street',
                'suburb' => 'Adelaide',
                'state' => 'South Australia',
                'postcode' => '5000',
            ])->id,
            'postal_address_id' => Address::factory()->create([
                'street_number' => '456',
                'street_name' => 'Test',
                'street_type' => 'Street',
                'suburb' => 'Adelaide',
                'state' => 'South Australia',
                'postcode' => '5000',
            ])->id,
            'is_sole_trader' => true,
            'abn' => '11111111111',
            'legal_entity_name' => 'Some Business Pty Ltd',
            'business_name' => 'Some Business',
            'primary_business_location_id' => Address::factory()->create([
                'street_number' => '789',
                'street_name' => 'Test',
                'street_type' => 'Street',
                'suburb' => 'Adelaide',
                'state' => 'South Australia',
                'postcode' => '5000',
            ]),
            'website' => 'https://example.com',
            'abn_registration_date' => Date::parse('2000-07-23'),
            'gst_registration_date' => Date::parse('2010-11-4'),
            'business_background' => 'Some business background',
            'introducer_agreement_type' => IntroducerAgreementType::AFX,
            'introducer_category' => IntroducerCategory::Other,
            'introducer_other_category' => 'Other category',
            'introducer_primary_email' => 'primary@introducer.test',
            'introducer_secondary_email' => 'secondary@introducer.test',
            'introducer_bank_account_name' => 'Introducer Bank Account Name',
            'introducer_bank_account_bsb' => '123456',
            'introducer_bank_account_number' => '1234567890',
        ]);

    actingAs($broker);

    patchJson(
        uri: route('api.v2.individuals.update', [
            'individual' => $individual->id,
        ]),
        data: [
            'firstName' => 'First',
            'middleName' => 'Middle',
            'lastName' => 'Last',
            'preferredName' => 'Preferred',
            'phone' => '0400000000',
            'email' => 'updated@example.test',
            'dateOfBirth' => '1988-01-01',
            'isSoleTrader' => true,
            'residentialAddress' => [
                'streetNumber' => '321',
                'streetName' => 'Name',
                'streetType' => 'Road',
                'suburb' => 'Sydney',
                'postcode' => '2000',
                'state' => State::newSouthWales()->value,
            ],
            'postalAddress' => [
                'streetNumber' => '654',
                'streetName' => 'Name',
                'streetType' => 'Road',
                'suburb' => 'Sydney',
                'postcode' => '2000',
                'state' => State::newSouthWales()->value,
            ],
            'abn' => '22222222222',
            'legalEntityName' => 'New Legal Entity Name',
            'businessName' => 'New Business Name',
            'primaryBusinessLocation' => [
                'streetNumber' => '987',
                'streetName' => 'Name',
                'streetType' => 'Road',
                'suburb' => 'Sydney',
                'postcode' => '2000',
                'state' => State::newSouthWales()->value,
            ],
            'website' => 'https://new.example.com',
            'abnRegistrationDate' => '2020-01-01',
            'gstRegistrationDate' => '2020-01-01',
            'businessBackground' => 'New Business Background',
            'introducerAgreementType' => IntroducerAgreementType::PrivatePaid->value,
            'introducerCategory' => IntroducerCategory::Accountant,
            'introducerOtherCategory' => null,
            'introducerPrimaryEmail' => 'new.primary@introducer.test',
            'introducerSecondaryEmail' => 'new.secondary@introducer.test',
            'introducerBankAccountName' => 'New Introducer Bank Account Name',
            'introducerBankAccountBsb' => '654321',
            'introducerBankAccountNumber' => '0987654321',
        ],
    )
        ->assertOk()
        ->assertJson(
            fn (AssertableJson $json) => $json
                ->where('id', $individual->id)
                ->has('owner', fn (AssertableJson $json) => $json
                    ->where('id', $broker->id)
                    ->where('name', 'testing.user')
                    ->where('firstName', null)
                    ->where('lastName', null)
                )
                ->where('isArchived', false)
                ->where('firstName', 'First')
                ->where('lastName', 'Last')
                ->where('isSoleTrader', true)
                ->where('middleName', 'Middle')
                ->where('preferredName', 'Preferred')
                ->where('phone', '0400000000')
                ->where('email', 'updated@example.test')
                ->where('dateOfBirth', '1988-01-01')
                ->has(
                    'residentialAddress',
                    fn (AssertableJson $json) => $json
                        ->where('streetNumber', '321')
                        ->where('streetName', 'Name')
                        ->where('streetType', 'Road')
                        ->where('suburb', 'Sydney')
                        ->where('state', 'New South Wales')
                        ->where('postcode', '2000')
                        ->where('fullAddress', '321 Name Road Sydney New South Wales 2000')
                        ->etc()
                )
                ->has(
                    'postalAddress',
                    fn (AssertableJson $json) => $json
                        ->where('streetNumber', '654')
                        ->where('streetName', 'Name')
                        ->where('streetType', 'Road')
                        ->where('suburb', 'Sydney')
                        ->where('state', 'New South Wales')
                        ->where('postcode', '2000')
                        ->where('fullAddress', '654 Name Road Sydney New South Wales 2000')
                        ->etc()
                )
                ->where('abn', '22222222222')
                ->where('legalEntityName', 'New Legal Entity Name')
                ->where('businessName', 'New Business Name')
                ->has(
                    'primaryBusinessLocation',
                    fn (AssertableJson $json) => $json
                        ->where('streetNumber', '987')
                        ->where('streetName', 'Name')
                        ->where('streetType', 'Road')
                        ->where('suburb', 'Sydney')
                        ->where('state', 'New South Wales')
                        ->where('postcode', '2000')
                        ->where('fullAddress', '987 Name Road Sydney New South Wales 2000')
                        ->etc()
                )
                ->where('website', 'https://new.example.com')
                ->where('abnRegistrationDate', '2020-01-01')
                ->where('gstRegistrationDate', '2020-01-01')
                ->where('businessBackground', 'New Business Background')
                ->where('isIntroducer', true)
                ->where('isActiveIntroducer', true)
                ->where('isActiveIntroducerContact', false)
                ->where('introducerAgreementType', IntroducerAgreementType::PrivatePaid->value)
                ->where('introducerCategory', IntroducerCategory::Accountant->value)
                ->where('introducerOtherCategory', null)
                ->where('introducerPrimaryEmail', 'new.primary@introducer.test')
                ->where('introducerSecondaryEmail', 'new.secondary@introducer.test')
                ->where('introducerBankAccountName', 'New Introducer Bank Account Name')
                ->where('introducerBankAccountBsb', '654321')
                ->where('introducerBankAccountNumber', '0987654321')
                ->where('fullname', 'First (Preferred) Middle Last')
                ->etc()
        );

    expect($individual->refresh())
        ->is_archived->toBeFalse()
        ->first_name->toBe('First')
        ->last_name->toBe('Last')
        ->is_sole_trader->toBeTrue()
        ->middle_name->toBe('Middle')
        ->preferred_name->toBe('Preferred')
        ->phone->formatted()->toBe('0400 000 000')
        ->email->toBe('updated@example.test')
        ->date_of_birth->toEqual(Date::parse('1988-01-01'))
        ->and($individual->residentialAddress)
        ->street_number->toBe('321')
        ->street_name->toBe('Name')
        ->street_type->toBe('Road')
        ->suburb->toBe('Sydney')
        ->state->toBe(State::newSouthWales()->value)
        ->postcode->toBe('2000')
        ->and($individual->postalAddress)
        ->street_number->toBe('654')
        ->street_name->toBe('Name')
        ->street_type->toBe('Road')
        ->suburb->toBe('Sydney')
        ->state->toBe(State::newSouthWales()->value)
        ->postcode->toBe('2000')
        ->and($individual)
        ->abn->toBe('22222222222')
        ->legal_entity_name->toBe('New Legal Entity Name')
        ->business_name->toBe('New Business Name')
        ->and($individual->primaryBusinessLocation)
        ->street_number->toBe('987')
        ->street_name->toBe('Name')
        ->street_type->toBe('Road')
        ->suburb->toBe('Sydney')
        ->state->toBe(State::newSouthWales()->value)
        ->postcode->toBe('2000')
        ->and($individual)
        ->website->toBe('https://new.example.com')
        ->abn_registration_date->toEqual(Date::parse('2020-01-01'))
        ->gst_registration_date->toEqual(Date::parse('2020-01-01'))
        ->business_background->toBe('New Business Background')
        ->introducer_agreement_type->toBe(IntroducerAgreementType::PrivatePaid)
        ->introducer_category->toBe(IntroducerCategory::Accountant)
        ->introducer_other_category->toBeNull()
        ->introducer_primary_email->toBe('new.primary@introducer.test')
        ->introducer_secondary_email->toBe('new.secondary@introducer.test')
        ->introducer_bank_account_name->toBe('New Introducer Bank Account Name')
        ->introducer_bank_account_bsb->toBe('654321')
        ->introducer_bank_account_number->toBe('0987654321');
});

it('clears address fields when null values are passed', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');

    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup);

    $individual = Individual::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'is_sole_trader' => false,
            'introducer_agreement_type' => IntroducerAgreementType::None,
            'residential_address_id' => Address::factory()->create([
                'street_number' => '123',
                'street_name' => 'Test',
                'street_type' => 'Street',
                'suburb' => 'Adelaide',
                'state' => 'South Australia',
                'postcode' => '5000',
            ])->id,
        ]);

    actingAs($broker);

    patchJson(
        uri: route('api.v2.individuals.update', [
            'individual' => $individual->id,
        ]),
        data: [
            'firstName' => 'John',
            'lastName' => 'Smith',
            'isSoleTrader' => false,
            'introducerAgreementType' => IntroducerAgreementType::None->value,
            'residentialAddress' => [
                'streetNumber' => null,
                'streetName' => null,
                'streetType' => null,
                'suburb' => null,
                'postcode' => null,
                'state' => null,
            ],
        ],
    )->assertOk();

    $individual->refresh();

    expect($individual->residentialAddress)
        ->street_number->toBeNull()
        ->street_name->toBeNull()
        ->street_type->toBeNull()
        ->suburb->toBeNull()
        ->state->toBeNull()
        ->postcode->toBeNull();
});

it('does not create empty addresses when address is not provided', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');

    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup);

    $individual = Individual::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'is_sole_trader' => false,
            'introducer_agreement_type' => IntroducerAgreementType::None,
            'residential_address_id' => null,
        ]);

    expect($individual->residential_address_id)->toBeNull();

    $addressCountBefore = Address::count();

    actingAs($broker);

    patchJson(
        uri: route('api.v2.individuals.update', [
            'individual' => $individual->id,
        ]),
        data: [
            'firstName' => 'John',
            'lastName' => 'Smith',
            'isSoleTrader' => false,
            'introducerAgreementType' => IntroducerAgreementType::None->value,
        ],
    )->assertOk();

    $individual->refresh();

    expect($individual->residential_address_id)->toBeNull()
        ->and(Address::count())->toBe($addressCountBefore);
});

it('configures a partner portal if required', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->newcrm()->create();

    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup);

    $individual = Individual::factory()->ownedByBrokerGroup($brokerGroup)->create([
        'is_sole_trader' => true,
        'introducer_agreement_type' => IntroducerAgreementType::PrivateUnpaid,
    ]);

    ConfigurePartnerPortal::shouldBeInvoked()
        ->once()
        ->withArgs(fn ($individualArg) => $individualArg->is($individual)
            && $individualArg->introducer_agreement_type === IntroducerAgreementType::PrivatePaid
        );

    actingAs($broker);

    patchJson(route('api.v2.individuals.update', ['individual' => $individual->id]), [
        'introducerAgreementType' => IntroducerAgreementType::PrivatePaid->value,
        'introducerCategory' => IntroducerCategory::Lawyer->value,
        'isSoleTrader' => true,
        'firstName' => 'Foo',
        'lastName' => 'Bar',
        'email' => 'foo@bar.test',
    ])->assertOk();
});
