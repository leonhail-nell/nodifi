<?php

declare(strict_types=1);

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Enums\TrustType;
use App\Models\Application\Address;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\State;
use App\User;
use App\Values\AustralianPhoneNumber;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns the organisation', function () {
    $user = User::factory()->newcrm()->create([
        'first_name' => 'testing',
        'last_name' => 'user',
    ]);

    $organisation = Organisation::factory()
        ->ownedBy($user)
        ->ownedByBrokerGroup($user->defaultGroup)
        ->for(Address::factory()->fakeStreet(), 'primaryBusinessLocation')
        ->create([
            'kind_id' => Kinds\Business::trust(),
            'trust_type' => TrustType::DiscretionaryTrust,
            'legal_name' => 'Legal Name Pty Ltd',
            'business_name' => 'Legal Name',
            'abn' => '111',
            'acn' => '222',
            'business_background' => '<p>Foo!</p>',
            'abn_registration_date' => '2020-01-01',
            'gst_registration_date' => '2020-02-02',
            'website' => 'https://foo.bar/example',
            'phone' => AustralianPhoneNumber::make('04111111111'),
            'introducer_primary_email' => 'primary@example.test',
            'introducer_secondary_email' => 'secondary@example.test',
            'introducer_bank_account_name' => 'Bank Acc Name',
            'introducer_bank_account_number' => '123456789',
            'introducer_bank_account_bsb' => '123456',
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
            'introducer_category' => IntroducerCategory::Lawyer,
            'introducer_other_category' => 'Foo description',
        ]);

    actingAs($user);

    getJson(route('api.v2.organisations.show', [
        'organisation' => $organisation->id,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->id->toBe($organisation->id)
            ->and($response->json('owner'))
            ->name->toBe('testing user')
            ->firstName->toBe('testing')
            ->lastName->toBe('user')
            ->and($response->json())
            ->displayName->toBe('Legal Name Pty Ltd')
            ->displayType->toBe('Discretionary Trust')
            ->roles->toBe([])
            ->organisationType->toBe(Kinds\Business::trust()->value)
            ->trustType->toBe(TrustType::DiscretionaryTrust->value)
            ->abn->toBe('111')
            ->acn->toBe('222')
            ->legalEntityName->toBe('Legal Name Pty Ltd')
            ->businessName->toBe('Legal Name')
            ->businessBackground->toBe('<p>Foo!</p>')
            ->primaryBusinessLocation->streetNumber->toBe('123')
            ->primaryBusinessLocation->streetName->toBe('Fake')
            ->primaryBusinessLocation->streetType->toBe('Street')
            ->primaryBusinessLocation->suburb->toBe('Adelaide')
            ->primaryBusinessLocation->state->toBe(State::southAustralia()->value)
            ->primaryBusinessLocation->postcode->toBe('5000')
            ->primaryBusinessLocation->country->toBe(Country::australia()->value)
            ->abnRegistrationDate->toBe('2020-01-01')
            ->gstRegistrationDate->toBe('2020-02-02')
            ->website->toBe('https://foo.bar/example')
            ->phoneNumber->toBe('0411111111')
            ->isIntroducer->toBeFalse()
            ->introducerPrimaryEmail->toBe('primary@example.test')
            ->introducerSecondaryEmail->toBe('secondary@example.test')
            ->introducerBankAccountName->toBe('Bank Acc Name')
            ->introducerBankAccountNumber->toBe('123456789')
            ->introducerBankAccountBsb->toBe('123456')
            ->introducerAgreementType->toBe(IntroducerAgreementType::PrivatePaid->value)
            ->introducerCategory->toBe(IntroducerCategory::Lawyer->value)
            ->introducerOtherCategory->toBe('Foo description')
        );
});
