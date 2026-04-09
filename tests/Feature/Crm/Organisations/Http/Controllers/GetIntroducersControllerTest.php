<?php

declare(strict_types=1);

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Loan;
use App\Models\Crm\Organisation;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

it('returns the organisation introducer data when there is no introducer', function () {
    $user = User::factory()->newcrm()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::None,
            'introducer_category' => IntroducerCategory::Other,
            'introducer_other_category' => 'Other text',
        ]);

    actingAs($user)
        ->getJson(route('api.v2.organisations.introducers', [
            'organisation' => $organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->isActive->toBeFalse()
            ->isAfx->toBeFalse()
            ->numberOfReferrals->toBe(0)
            ->totalLending->value->toBe('0.00')
            ->totalLending->currency->toBe('$0.00')
            ->totalCommissions->value->toBe('0.00')
            ->totalCommissions->currency->toBe('$0.00')
            ->agreementType->toBe(IntroducerAgreementType::None->value)
            ->introducerCategory->toBe(IntroducerCategory::Other->value)
            ->introducerOtherCategory->toBe('Other text')
            ->isReferralPortalActive->toBeFalse()
            ->introducerContacts->toBe([])
            ->applications->toBe([])
            ->loans->toBe([])
        );
});

it('returns the organisation introducer data when there is an introducer', function () {
    $user = User::factory()->newcrm()->create();

    $group = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_group_id' => $group->id,
            'introducer_category' => IntroducerCategory::Lawyer,
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
            'introducer_primary_email' => 'primary@example.test',
            'introducer_secondary_email' => 'secondary@example.test',
            'introducer_bank_account_name' => 'Bank Acc Name',
            'introducer_bank_account_number' => '123456789',
            'introducer_bank_account_bsb' => '123456',
        ]);

    actingAs($user)
        ->getJson(route('api.v2.organisations.introducers', [
            'organisation' => $organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->isActive->toBeTrue()
            ->isAfx->toBeFalse()
            ->numberOfReferrals->toBe(0)
            ->totalLending->value->toBe('0.00')
            ->totalLending->currency->toBe('$0.00')
            ->totalCommissions->value->toBe('0.00')
            ->totalCommissions->currency->toBe('$0.00')
            ->agreementType->toBe(IntroducerAgreementType::PrivatePaid->value)
            ->introducerCategory->toBe(IntroducerCategory::Lawyer->value)
            ->isReferralPortalActive->toBeTrue()
            ->introducerPrimaryEmail->toBe('primary@example.test')
            ->introducerSecondaryEmail->toBe('secondary@example.test')
            ->introducerBankAccountName->toBe('Bank Acc Name')
            ->introducerBankAccountNumber->toBe('123456789')
            ->introducerBankAccountBsb->toBe('123456')
            ->introducerContacts->toBe([])
            ->applications->toBe([])
            ->loans->toBe([])
        );
});

it('returns the number of referrals, totalLending, and total commissions', function () {
    $user = User::factory()->newcrm()->create();

    $group = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $referrer = User::factory()->active()->create([
        'default_group_id' => $group->id,
    ]);

    $referrer->groups()->attach($group);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_group_id' => $group->id,
            'introducer_category' => IntroducerCategory::Accountant,
        ]);

    Application::factory()
        ->won()
        ->has(Loan::factory()->noFinancedFees()->state([
            'product_type' => ProductType::PersonalLoan,
            'actual_required_loan_amount' => 50000.00,
            'actual_broker_commission_inc_gst' => 1000.00,
        ]))
        ->create([
            'referred_by_id' => $referrer->id,
        ]);

    Application::factory()
        ->won()
        ->has(Loan::factory()->noFinancedFees()->state([
            'product_type' => ProductType::PersonalLoan,
            'actual_required_loan_amount' => 30000.00,
            'actual_broker_commission_inc_gst' => 1000.00,
        ]))
        ->create([
            'referred_by_id' => $referrer->id,
        ]);

    // Exclude as it is not referred by the group.
    Application::factory()
        ->won()
        ->has(Loan::factory()->noFinancedFees()->state([
            'product_type' => ProductType::PersonalLoan,
            'actual_required_loan_amount' => 1000.00,
            'actual_broker_commission_inc_gst' => 1000.00,
        ]))
        ->create();

    // Exclude as it is not won.
    Application::factory()
        ->submitted()
        ->has(Loan::factory()->noFinancedFees()->state([
            'product_type' => ProductType::PersonalLoan,
            'actual_required_loan_amount' => 1000.00,
            'actual_broker_commission_inc_gst' => 1000.00,
        ]))
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.organisations.introducers', [
            'organisation' => $organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->numberOfReferrals->toBe(2)
            ->totalLending->value->toBe('80000.00')
            ->totalCommissions->value->toBe('2000.00')
        );
});

it('returns the introducer contacts when they exist', function () {
    $user = User::factory()->newcrm()->create();

    $group = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $group->id,
    ]);

    $introducerUser->groups()->attach($group);

    $introducerUser->userSetting()->update([
        'introducer' => true,
        'introducer_support' => true,
        'introducer_email' => 'introducer@example.com',
        'introducer_phone' => '0400000000',
    ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_group_id' => $group->id,
            'introducer_category' => IntroducerCategory::Accountant,
        ]);

    $individual = \App\Models\Crm\Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    $introducerUser->individuals()->attach($individual);

    actingAs($user)
        ->getJson(route('api.v2.organisations.introducers', [
            'organisation' => $organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->introducerContacts->toHaveCount(1)
            ->introducerContacts->{0}->id->toBe($introducerUser->id)
            ->introducerContacts->{0}->individualId->toBe($individual->id)
            ->introducerContacts->{0}->email->toBe('introducer@example.com')
            ->introducerContacts->{0}->phone->toBe('0400 000 000')
            ->introducerContacts->{0}->roles->toContain('Introducer')
            ->introducerContacts->{0}->roles->toContain('Support')
        );
});

it('return inactive users as they can still refere deals without a login', function () {
    $user = User::factory()->newcrm()->create();

    $group = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $introducerUser = User::factory()->inactive()->create([
        'default_group_id' => $group->id,
    ]);

    $introducerUser->groups()->attach($group);

    $introducerUser->userSetting()->update([
        'introducer' => true,
        'introducer_support' => false,
        'introducer_email' => 'introducer@example.com',
        'introducer_phone' => '0400000000',
    ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_group_id' => $group->id,
            'introducer_category' => IntroducerCategory::Accountant,
        ]);

    $individual = \App\Models\Crm\Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    $introducerUser->individuals()->attach($individual);

    actingAs($user)
        ->getJson(route('api.v2.organisations.introducers', [
            'organisation' => $organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->introducerContacts->toHaveCount(1)
        );
});

it('does not return inactive introducer contacts', function () {
    $user = User::factory()->newcrm()->create();

    $group = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $group->id,
    ]);

    $introducerUser->groups()->attach($group);

    $introducerUser->userSetting()->update([
        'introducer' => false,
        'introducer_support' => false,
        'introducer_email' => 'introducer@example.com',
        'introducer_phone' => '0400000000',
    ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_group_id' => $group->id,
            'introducer_category' => IntroducerCategory::Accountant,
        ]);

    $individual = \App\Models\Crm\Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    $introducerUser->individuals()->attach($individual);

    actingAs($user)
        ->getJson(route('api.v2.organisations.introducers', [
            'organisation' => $organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->introducerContacts->toHaveCount(0)
        );
});

it('returns the applications when they exist', function () {
    $user = User::factory()->newcrm()->create();

    $group = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $referrer = User::factory()->active()->create([
        'default_group_id' => $group->id,
    ]);

    $referrer->groups()->attach($group);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_group_id' => $group->id,
            'introducer_category' => IntroducerCategory::Accountant,
        ]);

    $application = Application::factory()
        ->submitted()
        ->withLoan()
        ->create([
            'referred_by_id' => $referrer->id,
        ]);

    // Exclude as this application is won.
    Application::factory()
        ->won()
        ->withLoan()
        ->create([
            'referred_by_id' => $referrer->id,
        ]);

    // Exclude as this application is not referred by a relevant user.
    Application::factory()
        ->submitted()
        ->withLoan()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.organisations.introducers', [
            'organisation' => $organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->applications->toHaveCount(1)
            ->applications->{0}->id->toBe($application->id)
        );
});

it('returns the loans when they exist', function () {
    $user = User::factory()->newcrm()->create();

    $group = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $referrer = User::factory()->active()->create([
        'default_group_id' => $group->id,
    ]);

    $referrer->groups()->attach($group);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_group_id' => $group->id,
            'introducer_category' => IntroducerCategory::Accountant,
        ]);

    $application = Application::factory()
        ->won()
        ->withLoan()
        ->create([
            'referred_by_id' => $referrer->id,
        ])
        ->refresh();

    // Exclude as this application is not won.
    Application::factory()
        ->submitted()
        ->withLoan()
        ->create([
            'referred_by_id' => $referrer->id,
        ]);

    // Exclude as this application is not referred by a relevant user.
    Application::factory()
        ->won()
        ->withLoan()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.organisations.introducers', [
            'organisation' => $organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->loans->toHaveCount(1)
            ->loans->{0}->id->toBe($application->loan->id)
        );
});

it('returns the number of applications and loans', function () {
    $user = User::factory()->newcrm()->create();

    $group = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $referrer = User::factory()->active()->create([
        'default_group_id' => $group->id,
    ]);

    $referrer->groups()->attach($group);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_group_id' => $group->id,
            'introducer_category' => IntroducerCategory::Accountant,
        ]);

    // Not won - is an "Application".
    Application::factory()
        ->has(Loan::factory()->noFinancedFees()->state([
            'product_type' => ProductType::PersonalLoan,
            'actual_required_loan_amount' => 50000.00,
            'actual_broker_commission_inc_gst' => 1000.00,
        ]))
        ->create([
            'referred_by_id' => $referrer->id,
        ]);

    // Won - is a "Loan".
    Application::factory()
        ->won()
        ->has(Loan::factory()->noFinancedFees()->state([
            'product_type' => ProductType::PersonalLoan,
            'actual_required_loan_amount' => 30000.00,
            'actual_broker_commission_inc_gst' => 1000.00,
        ]))
        ->create([
            'referred_by_id' => $referrer->id,
        ]);

    actingAs($user)
        ->getJson(route('api.v2.organisations.introducers', [
            'organisation' => $organisation->id,
        ]))
        ->dump()
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->totalApplications->toBe(1)
            ->totalLoans->toBe(1)
        );
});
