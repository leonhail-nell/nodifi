<?php

declare(strict_types=1);

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Crm\Organisations\Actions\CheckForDuplicates;
use App\Enums\TrustType;
use App\Models\Application\Address;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\State;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');
    $this->broker->groups()->attach($this->brokerGroup);
    $this->broker->defaultGroup()->associate($this->brokerGroup);

    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'kind_id' => Kinds\Business::company()->value,
            'trust_type' => null,
            'legal_name' => 'Original Company Pty Ltd',
            'business_name' => 'Original Company',
            'abn' => '11111111111',
            'acn' => '111111111',
            'website' => 'https://original.com',
            'phone' => AustralianPhoneNumber::make('0400000000'),
            'abn_registration_date' => '2020-01-01',
            'gst_registration_date' => '2021-01-01',
            'business_background' => 'Original background',
            'introducer_agreement_type' => IntroducerAgreementType::AFX,
            'introducer_category' => IntroducerCategory::Accountant,
            'introducer_other_category' => null,
            'introducer_primary_email' => 'primary@original.com',
            'introducer_secondary_email' => 'secondary@original.com',
            'introducer_bank_account_name' => 'Original Bank Account',
            'introducer_bank_account_bsb' => '123456',
            'introducer_bank_account_number' => '1234567890',
            'primary_business_location_id' => Address::factory()->create([
                'street_number' => '123',
                'street_name' => 'Original',
                'street_type' => 'Street',
                'suburb' => 'Melbourne',
                'state' => State::victoria(),
                'postcode' => '3000',
            ])->id,
        ]);

    actingAs($this->broker);
});

it('updates an organisation successfully', function () {
    CheckForDuplicates::shouldBeInvoked()
        ->twice()
        ->andReturn(collect(), collect());

    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::trust()->value,
        'trustType' => TrustType::UnitTrust->value,
        'legalName' => 'Updated Trust Name',
        'businessName' => 'Updated Business',
        'abn' => '22222222222',
        'acn' => '222222222',
        'website' => 'https://updated.com',
        'phone' => '0411111111',
        'abnRegistrationDate' => '2022-01-01',
        'gstRegistrationDate' => '2023-01-01',
        'businessBackground' => 'Updated background',
        'introducerAgreementType' => IntroducerAgreementType::PrivatePaid->value,
        'introducerCategory' => IntroducerCategory::Other->value,
        'introducerOtherCategory' => 'Custom Category',
        'introducerPrimaryEmail' => 'new.primary@updated.com',
        'introducerSecondaryEmail' => 'new.secondary@updated.com',
        'introducerBankAccountName' => 'Updated Bank Account',
        'introducerBankAccountBsb' => '654321',
        'introducerBankAccountNumber' => '9876543210',
        'primaryBusinessLocation' => [
            'streetNumber' => '456',
            'streetName' => 'Updated',
            'streetType' => 'Avenue',
            'suburb' => 'Sydney',
            'state' => State::newSouthWales()->value,
            'postcode' => '2000',
        ],
    ])
        ->assertOk()
        ->assertJson(
            fn (AssertableJson $json) => $json
                ->where('id', $this->organisation->id)
                ->where('isArchived', false)
                ->where('displayName', 'Updated Trust Name')
                ->where('displayType', 'Unit Trust')
                ->where('organisationType', Kinds\Business::trust()->value)
                ->where('trustType', TrustType::UnitTrust->value)
                ->where('abn', '22222222222')
                ->where('acn', '222222222')
                ->where('legalEntityName', 'Updated Trust Name')
                ->where('businessName', 'Updated Business')
                ->where('businessBackground', 'Updated background')
                ->has(
                    'primaryBusinessLocation',
                    fn (AssertableJson $json) => $json
                        ->where('streetNumber', '456')
                        ->where('streetName', 'Updated')
                        ->where('streetType', 'Avenue')
                        ->where('suburb', 'Sydney')
                        ->where('state', 'New South Wales')
                        ->where('postcode', '2000')
                        ->etc()
                )
                ->where('abnRegistrationDate', '2022-01-01')
                ->where('gstRegistrationDate', '2023-01-01')
                ->where('website', 'https://updated.com')
                ->where('phoneNumber', '0411111111')
                ->where('isIntroducer', false)
                ->where('introducerPrimaryEmail', 'new.primary@updated.com')
                ->where('introducerSecondaryEmail', 'new.secondary@updated.com')
                ->where('introducerBankAccountName', 'Updated Bank Account')
                ->where('introducerBankAccountBsb', '654321')
                ->where('introducerBankAccountNumber', '9876543210')
                ->where('introducerAgreementType', IntroducerAgreementType::None->value)
                ->where('introducerCategory', IntroducerCategory::Other->value)
                ->where('introducerOtherCategory', 'Custom Category')
                ->etc()
        );

    expect($this->organisation->refresh())
        ->kind_id->toBe(Kinds\Business::trust()->value)
        ->trust_type->toBe(TrustType::UnitTrust)
        ->legal_name->toBe('Updated Trust Name')
        ->business_name->toBe('Updated Business')
        ->abn->toBe('22222222222')
        ->acn->toBe('222222222')
        ->website->toBe('https://updated.com')
        ->phone->value()->toBe('0411111111')
        ->abn_registration_date->format('Y-m-d')->toBe('2022-01-01')
        ->gst_registration_date->format('Y-m-d')->toBe('2023-01-01')
        ->business_background->toBe('Updated background')
        ->introducer_agreement_type->toBe(IntroducerAgreementType::None)
        ->introducer_category->toBe(IntroducerCategory::Other)
        ->introducer_other_category->toBe('Custom Category')
        ->introducer_primary_email->toBe('new.primary@updated.com')
        ->introducer_secondary_email->toBe('new.secondary@updated.com')
        ->introducer_bank_account_name->toBe('Updated Bank Account')
        ->introducer_bank_account_bsb->toBe('654321')
        ->introducer_bank_account_number->toBe('9876543210');

    expect($this->organisation->phone->formatted())->toBe('0411 111 111');

    expect($this->organisation->refresh()->primaryBusinessLocation->refresh())
        ->street_number->toBe('456')
        ->street_name->toBe('Updated')
        ->street_type->toBe('Avenue')
        ->suburb->toBe('Sydney')
        ->state->toBe(State::newSouthWales()->value)
        ->postcode->toBe('2000');
});

it('updates organisation with minimal data', function () {
    CheckForDuplicates::shouldBeInvoked()
        ->twice()
        ->andReturn(collect(), collect());

    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::partnership()->value,
    ])
        ->assertOk()
        ->assertJson(
            fn (AssertableJson $json) => $json
                ->where('id', $this->organisation->id)
                ->where('organisationType', Kinds\Business::partnership()->value)
                ->etc()
        );
    expect($this->organisation->refresh())
        ->kind_id->toBe(Kinds\Business::partnership()->value)
        ->trust_type->toBeNull();
});

it('validates required fields', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['entityType']);
});

it('validates trust type is required for trust entity type', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::trust()->value,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['trustType']);
});

it('validates ABN format', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'abn' => '123456789', // Too short
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['abn']);

    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'abn' => '123456789012', // Too long
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['abn']);
});

it('validates ACN format', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'acn' => '12345678', // Too short
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['acn']);

    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'acn' => '1234567890', // Too long
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['acn']);
});

it('validates website URL format', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'website' => 'invalid-url',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['website']);
});

it('validates email formats', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'introducerPrimaryEmail' => 'invalid-email',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducerPrimaryEmail']);

    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'introducerSecondaryEmail' => 'invalid-email',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducerSecondaryEmail']);
});

it('validates BSB format', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'introducerBankAccountBsb' => '1234567', // Too long
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducerBankAccountBsb']);
});

it('validates postcode format', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'primaryBusinessLocation' => [
            'postcode' => '12345', // Too long
        ],
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['primaryBusinessLocation.postcode']);
});

it('validates state enum', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'primaryBusinessLocation' => [
            'state' => 'Invalid State',
        ],
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['primaryBusinessLocation.state']);
});

it('requires duplicate check acknowledgment when allowable duplicates exist', function () {
    CheckForDuplicates::shouldBeInvoked()
        ->once()
        ->withArgs([$this->broker->defaultGroup, '33333333333', '333333333', 'Duplicate Company', 'Duplicate Business'])
        ->andReturn(collect([Organisation::factory()->make()]))
        ->shouldReceive('__invoke')
        ->once()
        ->andReturn(collect());

    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'legalName' => 'Duplicate Company',
        'businessName' => 'Duplicate Business',
        'abn' => '33333333333',
        'acn' => '333333333',
        'introducerAgreementType' => IntroducerAgreementType::None->value,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['duplicatesChecked']);
});

it('allows update when allowable duplicate check is acknowledged', function () {
    CheckForDuplicates::shouldBeInvoked()
        ->twice()
        ->andReturn(
            collect([Organisation::factory()->make()]), // First call returns duplicates
            collect() // Second call returns no duplicates
        );

    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'legalName' => 'Duplicate Company',
        'duplicatesChecked' => true,
        'introducerAgreementType' => IntroducerAgreementType::None->value,
    ])
        ->assertOk();
    expect($this->organisation->refresh()->legal_name)->toBe('Duplicate Company');
});

it('blocks update when hard duplicates exist (ABN/ACN only)', function () {
    CheckForDuplicates::shouldBeInvoked()
        ->twice()
        ->andReturn(
            collect(), // First call returns no duplicates
            collect([Organisation::factory()->make()]) // Second call returns duplicates
        );

    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'legalName' => 'New Company Name',
        'businessName' => 'New Business Name',
        'abn' => '44444444444',
        'acn' => '444444444',
        'introducerAgreementType' => IntroducerAgreementType::None->value,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['duplicatesChecked']);
});

it('blocks update when hard duplicates exist even with duplicatesChecked=true', function () {
    CheckForDuplicates::shouldBeInvoked()
        ->twice()
        ->andReturn(
            collect(), // First call returns no duplicates
            collect([Organisation::factory()->make()]) // Second call returns duplicates
        );

    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'legalName' => 'Another Company',
        'businessName' => 'Another Business',
        'abn' => '55555555555',
        'acn' => '555555555',
        'duplicatesChecked' => true, // Even with this true, should still fail
        'introducerAgreementType' => IntroducerAgreementType::None->value,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['duplicatesChecked']);
});

it('allows update when both allowable and hard duplicate checks return no duplicates', function () {
    CheckForDuplicates::shouldBeInvoked()
        ->twice()
        ->andReturn(
            collect(), // First call returns no duplicates
            collect() // Second call returns no duplicates
        );

    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'legalName' => 'Clean Company',
        'businessName' => 'Clean Business',
        'abn' => '66666666666',
        'acn' => '666666666',
        'introducerAgreementType' => IntroducerAgreementType::None->value,
    ])
        ->assertOk();
    expect($this->organisation->refresh()->legal_name)->toBe('Clean Company');
});

it('blocks update when both allowable and hard duplicates exist without acknowledgment', function () {
    CheckForDuplicates::shouldBeInvoked()
        ->twice()
        ->andReturn(
            collect([Organisation::factory()->make()]), // First call returns duplicates
            collect([Organisation::factory()->make()]) // Second call also returns duplicates
        );

    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'legalName' => 'Double Duplicate',
        'businessName' => 'Double Business',
        'abn' => '77777777777',
        'acn' => '777777777',
        'introducerAgreementType' => IntroducerAgreementType::None->value,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['duplicatesChecked']);
});

it('blocks update when both allowable and hard duplicates exist even with acknowledgment', function () {
    CheckForDuplicates::shouldBeInvoked()
        ->twice()
        ->andReturn(
            collect([Organisation::factory()->make()]), // First call returns duplicates
            collect([Organisation::factory()->make()]) // Second call also returns duplicates
        );

    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'legalName' => 'Double Duplicate Ack',
        'businessName' => 'Double Business Ack',
        'abn' => '88888888888',
        'acn' => '888888888',
        'duplicatesChecked' => true, // Even with acknowledgment, hard duplicates block the update
        'introducerAgreementType' => IntroducerAgreementType::None->value,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['duplicatesChecked']);
});

it('throws runtime exception when user has no default group', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    // Remove the default group
    $user->defaultGroup()->dissociate();
    $user->save();

    actingAs($user);

    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
    ])
        ->assertForbidden();
});

it('validates entity type enum', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => 'invalid-type',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['entityType']);
});

it('validates trust type enum', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::trust()->value,
        'trustType' => 'invalid-trust-type',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['trustType']);
});

it('validates introducer agreement type enum', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'introducerAgreementType' => 'invalid-agreement-type',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducerAgreementType']);
});

it('validates introducer category enum', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'introducerAgreementType' => IntroducerAgreementType::AFX->value,
        'introducerCategory' => 'invalid-category',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducerCategory']);
});

it('requires introducer other category when category is Other', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'introducerAgreementType' => IntroducerAgreementType::AFX->value,
        'introducerCategory' => IntroducerCategory::Other->value,
        'introducerOtherCategory' => null,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducerOtherCategory']);
});

it('requires introducer category when agreement type is not None', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'introducerAgreementType' => IntroducerAgreementType::AFX->value,
        'introducerCategory' => null,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducerCategory']);
});

it('validates phone number format', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'phone' => 'invalid-phone',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['phone']);
});

it('validates date formats', function () {
    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'abnRegistrationDate' => '2023-02-30', // Invalid date (February doesn't have 30 days)
        'introducerAgreementType' => IntroducerAgreementType::None->value,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['abnRegistrationDate']);

    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'gstRegistrationDate' => '2023-13-01', // Invalid month
        'introducerAgreementType' => IntroducerAgreementType::None->value,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['gstRegistrationDate']);
});

it('updates primary business location when provided', function () {
    CheckForDuplicates::shouldBeInvoked()
        ->twice()
        ->andReturn(collect(), collect());

    $originalLocationId = $this->organisation->primary_business_location_id;

    patchJson(route('api.v2.organisations.update', ['organisation' => $this->organisation->id]), [
        'entityType' => Kinds\Business::company()->value,
        'introducerAgreementType' => IntroducerAgreementType::None->value,
        'primaryBusinessLocation' => [
            'streetNumber' => '999',
            'streetName' => 'New Location',
            'streetType' => 'Boulevard',
            'suburb' => 'Perth',
            'state' => State::westernAustralia()->value,
            'postcode' => '6000',
        ],
    ])
        ->assertOk();

    // Should update the existing location, not create a new one
    expect($this->organisation->refresh()->primary_business_location_id)->toBe($originalLocationId);

    expect($this->organisation->refresh()->primaryBusinessLocation->refresh())
        ->street_number->toBe('999')
        ->street_name->toBe('New Location')
        ->street_type->toBe('Boulevard')
        ->suburb->toBe('Perth')
        ->state->toBe(State::westernAustralia()->value)
        ->postcode->toBe('6000');
});
