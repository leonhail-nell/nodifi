<?php

declare(strict_types=1);

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Models\Application\Address;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Values\AustralianPhoneNumber;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('can get an individual', function () {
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
            'date_of_birth' => Date::create(2000, 5, 14),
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
            'abn_registration_date' => Date::create(2000, 7, 23),
            'gst_registration_date' => Date::create(2010, 11, 4),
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

    getJson(
        uri: route('api.v2.individuals.show', [
            'individual' => $individual->id,
        ]),
    )
        ->assertOk()
        ->assertJson(
            fn (AssertableJson $json) => $json
                ->has('id')
                ->has('owner', fn (AssertableJson $json) => $json
                    ->where('id', $broker->id)
                    ->where('name', 'testing.user')
                    ->where('firstName', null)
                    ->where('lastName', null)
                )
                ->where('isArchived', false)
                ->where('firstName', 'John')
                ->where('lastName', 'Smith')
                ->where('isSoleTrader', true)
                ->where('middleName', 'King')
                ->where('preferredName', 'Jonny')
                ->where('phone', '0445786315')
                ->where('email', 'individual@example.test')
                ->where('dateOfBirth', '2000-05-14')
                ->has(
                    'residentialAddress',
                    fn (AssertableJson $json) => $json
                        ->where('streetNumber', '123')
                        ->where('streetName', 'Test')
                        ->where('streetType', 'Street')
                        ->where('suburb', 'Adelaide')
                        ->where('state', 'South Australia')
                        ->where('postcode', '5000')
                        ->etc()
                )
                ->has(
                    'postalAddress',
                    fn (AssertableJson $json) => $json
                        ->where('streetNumber', '456')
                        ->where('streetName', 'Test')
                        ->where('streetType', 'Street')
                        ->where('suburb', 'Adelaide')
                        ->where('state', 'South Australia')
                        ->where('postcode', '5000')
                        ->etc()
                )
                ->where('abn', '11111111111')
                ->where('legalEntityName', 'Some Business Pty Ltd')
                ->where('businessName', 'Some Business')
                ->has(
                    'primaryBusinessLocation',
                    fn (AssertableJson $json) => $json
                        ->where('streetNumber', '789')
                        ->where('streetName', 'Test')
                        ->where('streetType', 'Street')
                        ->where('suburb', 'Adelaide')
                        ->where('state', 'South Australia')
                        ->where('postcode', '5000')
                        ->etc()
                )
                ->where('website', 'https://example.com')
                ->where('abnRegistrationDate', '2000-07-23')
                ->where('gstRegistrationDate', '2010-11-04')
                ->where('businessBackground', 'Some business background')
                ->where('isIntroducer', false)
                ->where('isActiveIntroducer', false)
                ->where('isIntroducerReferrer', false)
                ->where('isIntroducerSupport', false)
                ->where('isActiveIntroducerContact', false)
                ->where('introducerUserId', '')
                ->where('introducerGroupId', '')
                ->where('isIntroducerGroupAfx', false)
                ->where('introducerAgreementType', IntroducerAgreementType::AFX->value)
                ->where('introducerCategory', IntroducerCategory::Other->value)
                ->where('introducerOtherCategory', 'Other category')
                ->where('introducerPrimaryEmail', 'primary@introducer.test')
                ->where('introducerSecondaryEmail', 'secondary@introducer.test')
                ->where('introducerBankAccountName', 'Introducer Bank Account Name')
                ->where('introducerBankAccountBsb', '123456')
                ->where('introducerBankAccountNumber', '1234567890')
                ->where('fullname', 'John (Jonny) King Smith')
        );
});
