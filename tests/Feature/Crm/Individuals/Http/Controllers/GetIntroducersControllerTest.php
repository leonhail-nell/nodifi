<?php

declare(strict_types=1);

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Crm\Enums\PortalAccountStatus;
use App\Enums\Applications\ProductType;
use App\Enums\AuState;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Loan;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreementTerms;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\ReferralHubs\Actions\Agreement\ExecuteReferralHubAgreement;
use App\User;
use Illuminate\Support\Facades\Mail;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\MyCrmFixture;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

beforeEach(function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license_afx_agreements'),
    ]);

    Mail::fake();
});

it('returns individual introducer data for an individual with no introducer data', function () {
    $user = User::factory()->newcrm()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->soleTraderIntroducerGroup->toBeNull()
            ->introducerUsers->toBe([])
        );
});

it('returns individual introducer data for an individual sole trader', function () {
    $user = User::factory()->newcrm()->create();

    $introducerGroup = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->asSoleTrader()
        ->asIntroducer()
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
            'introducer_category' => IntroducerCategory::Accountant,
            'introducer_primary_email' => 'primary@example.test',
            'introducer_secondary_email' => 'secondary@example.test',
            'introducer_bank_account_name' => 'Bank Account Name',
            'introducer_bank_account_number' => '123456789',
            'introducer_bank_account_bsb' => '123-456',
        ]);

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $introducerGroup->id,
    ]);

    $individual->introducerUsers()->attach($introducerUser);

    $introducerUser->groups()->attach($introducerGroup);

    $introducerUser->userSetting()->update([
        'introducer' => true,
        'introducer_support' => false,
        'introducer_email' => 'introducer@example.com',
        'introducer_phone' => '0400000000',
    ]);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->soleTraderIntroducerGroup->portalAccountStatus->toBe(PortalAccountStatus::Enabled->value)
            ->soleTraderIntroducerGroup->introducerEmail->toBe('introducer@example.com')
            ->soleTraderIntroducerGroup->introducerPhone->toBe('0400000000')
            ->soleTraderIntroducerGroup->roles->toContain('Introducer')
            ->soleTraderIntroducerGroup->not->toBeNull()
            ->soleTraderIntroducerGroup->isActive->toBeTrue()
            ->soleTraderIntroducerGroup->isAfx->toBeFalse()
            ->soleTraderIntroducerGroup->numberOfReferrals->toBe(0)
            ->soleTraderIntroducerGroup->totalLending->value->toBe('0.00')
            ->soleTraderIntroducerGroup->totalLending->currency->toBe('$0.00')
            ->soleTraderIntroducerGroup->totalCommissions->value->toBe('0.00')
            ->soleTraderIntroducerGroup->totalCommissions->currency->toBe('$0.00')
            ->soleTraderIntroducerGroup->agreementType->toBe(IntroducerAgreementType::PrivatePaid->value)
            ->soleTraderIntroducerGroup->introducerCategory->toBe(IntroducerCategory::Accountant->value)
            ->soleTraderIntroducerGroup->isReferralPortalActive->toBeTrue()
            ->soleTraderIntroducerGroup->introducerPrimaryEmail->toBe('primary@example.test')
            ->soleTraderIntroducerGroup->introducerSecondaryEmail->toBe('secondary@example.test')
            ->soleTraderIntroducerGroup->introducerBankAccountName->toBe('Bank Account Name')
            ->soleTraderIntroducerGroup->introducerBankAccountNumber->toBe('123456789')
            ->soleTraderIntroducerGroup->introducerBankAccountBsb->toBe('123-456')
            ->soleTraderIntroducerGroup->introducerContacts->toHaveCount(1)
            ->soleTraderIntroducerGroup->introducerContacts->{0}->id->toBe($introducerUser->id)
            ->soleTraderIntroducerGroup->introducerContacts->{0}->email->toBe('introducer@example.com')
            ->soleTraderIntroducerGroup->introducerContacts->{0}->phone->toBe('0400 000 000')
            ->soleTraderIntroducerGroup->introducerContacts->{0}->roles->toContain('Introducer')
            ->soleTraderIntroducerGroup->applications->toBe([])
            ->soleTraderIntroducerGroup->loans->toBe([])
            ->introducerUsers->toBe([])
        );
});

it('returns individual introducer data for an individual that is not a sole trader and introduces for an organisation', function () {
    $user = User::factory()->newcrm()->create();

    $introducerGroup = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    // The organisation must belong to the introducer group for the user to be included.
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_group_id' => $introducerGroup->id,
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
        ]);

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $introducerGroup->id,
    ]);

    $individual->introducerUsers()->attach($introducerUser);

    $introducerUser->groups()->attach($introducerGroup);

    $introducerUser->userSetting()->update([
        'introducer' => true,
        'introducer_support' => true,
        'introducer_email' => 'introducer@example.com',
        'introducer_phone' => '0412345678',
    ]);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->soleTraderIntroducerGroup->toBeNull()
            ->introducerUsers->toHaveCount(1)
            ->introducerUsers->{0}->isActive->toBeTrue()
            ->introducerUsers->{0}->isAfx->toBeFalse()
            ->introducerUsers->{0}->portalAccountStatus->toBe(PortalAccountStatus::Enabled->value)
            ->introducerUsers->{0}->roles->toContain('Introducer')
            ->introducerUsers->{0}->roles->toContain('Support')
            ->introducerUsers->{0}->numberOfReferrals->toBe(0)
            ->introducerUsers->{0}->totalLending->value->toBe('0.00')
            ->introducerUsers->{0}->totalLending->currency->toBe('$0.00')
            ->introducerUsers->{0}->totalCommissions->value->toBe('0.00')
            ->introducerUsers->{0}->totalCommissions->currency->toBe('$0.00')
            ->introducerUsers->{0}->organisationName->toBe($organisation->display_name)
            ->introducerUsers->{0}->introducerEmail->toBe('introducer@example.com')
            ->introducerUsers->{0}->introducerPhone->toBe('0412345678')
            ->introducerUsers->{0}->applications->toBe([])
            ->introducerUsers->{0}->loans->toBe([])
        );
});

it('returns individual introducer data for an individual that is a sole trader, and also introduces for an organisation', function () {
    $user = User::factory()->newcrm()->create();

    $soleTraderIntroducerGroup = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $organisationIntroducerGroup = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->asSoleTrader()
        ->asIntroducer()
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::AFX,
            'introducer_category' => IntroducerCategory::Lawyer,
            'introducer_primary_email' => 'sole-trader@example.test',
            'introducer_secondary_email' => '',
            'introducer_bank_account_name' => 'Sole Trader Account',
            'introducer_bank_account_number' => '987654321',
            'introducer_bank_account_bsb' => '654-321',
        ]);

    // The organisation must be owned by the introducer group for the user to be included.
    // Also set introducer_group_id so this group is NOT identified as the sole trader group.
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($organisationIntroducerGroup)
        ->create([
            'introducer_group_id' => $organisationIntroducerGroup->id,
        ]);

    // Create organisation user first so it has index 0 after filtering.
    $organisationUser = User::factory()->active()->create([
        'default_group_id' => $organisationIntroducerGroup->id,
    ]);

    $individual->introducerUsers()->attach($organisationUser);

    $organisationUser->groups()->attach($organisationIntroducerGroup);

    $organisationUser->userSetting()->update([
        'introducer' => true,
        'introducer_support' => true,
        'introducer_email' => 'org-user@example.com',
        'introducer_phone' => '0400333444',
    ]);

    $soleTraderUser = User::factory()->active()->create([
        'default_group_id' => $soleTraderIntroducerGroup->id,
    ]);

    $individual->introducerUsers()->attach($soleTraderUser);

    $soleTraderUser->groups()->attach($soleTraderIntroducerGroup);

    $soleTraderUser->userSetting()->update([
        'introducer' => true,
        'introducer_support' => false,
        'introducer_email' => 'sole-trader-user@example.com',
        'introducer_phone' => '0400111222',
    ]);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->soleTraderIntroducerGroup->not->toBeNull()
            ->soleTraderIntroducerGroup->isActive->toBeTrue()
            ->soleTraderIntroducerGroup->organisationName->toBe($individual->legal_entity_name)
            ->soleTraderIntroducerGroup->agreementType->toBe(IntroducerAgreementType::AFX->value)
            ->soleTraderIntroducerGroup->introducerCategory->toBe(IntroducerCategory::Lawyer->value)
            ->soleTraderIntroducerGroup->introducerPrimaryEmail->toBe('sole-trader@example.test')
            ->soleTraderIntroducerGroup->introducerBankAccountName->toBe('Sole Trader Account')
            ->soleTraderIntroducerGroup->introducerBankAccountNumber->toBe('987654321')
            ->soleTraderIntroducerGroup->introducerBankAccountBsb->toBe('654-321')
            ->soleTraderIntroducerGroup->introducerContacts->toHaveCount(1)
            ->soleTraderIntroducerGroup->introducerContacts->{0}->id->toBe($soleTraderUser->id)
            ->introducerUsers->toHaveCount(1)
            ->introducerUsers->{0}->organisationId->toBe($organisation->id)
            ->introducerUsers->{0}->isActive->toBeTrue()
            ->introducerUsers->{0}->roles->toContain('Introducer')
            ->introducerUsers->{0}->roles->toContain('Support')
            ->introducerUsers->{0}->organisationName->toBe($organisation->display_name)
            ->introducerUsers->{0}->introducerEmail->toBe('org-user@example.com')
            ->introducerUsers->{0}->introducerPhone->toBe('0400333444')
        );
});

it('returns the referral count, total lending, and total commissions for a sole trader', function () {
    $user = User::factory()->newcrm()->create();

    $introducerGroup = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->asSoleTrader()
        ->asIntroducer()
        ->create();

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $introducerGroup->id,
    ]);

    $individual->introducerUsers()->attach($introducerUser);

    $introducerUser->groups()->attach($introducerGroup);

    Application::factory()
        ->won()
        ->has(Loan::factory()->noFinancedFees()->state([
            'product_type' => ProductType::PersonalLoan,
            'actual_required_loan_amount' => 50000.00,
            'actual_broker_commission_inc_gst' => 1000.00,
        ]))
        ->create([
            'referred_by_id' => $introducerUser->id,
        ]);

    Application::factory()
        ->won()
        ->has(Loan::factory()->noFinancedFees()->state([
            'product_type' => ProductType::PersonalLoan,
            'actual_required_loan_amount' => 30000.00,
            'actual_broker_commission_inc_gst' => 500.00,
        ]))
        ->create([
            'referred_by_id' => $introducerUser->id,
        ]);

    // Exclude as it is not referred by the group.
    Application::factory()
        ->won()
        ->has(Loan::factory()->noFinancedFees()->state([
            'product_type' => ProductType::PersonalLoan,
            'actual_required_loan_amount' => 1000.00,
            'actual_broker_commission_inc_gst' => 100.00,
        ]))
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->soleTraderIntroducerGroup->numberOfReferrals->toBe(2)
            ->soleTraderIntroducerGroup->totalLending->value->toBe('80000.00')
            ->soleTraderIntroducerGroup->totalCommissions->value->toBe('1500.00')
        );
});

it('returns the referral count, total lending, and total commissions for an organisation introducer user', function () {
    $user = User::factory()->newcrm()->create();

    $introducerGroup = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    // The organisation must belong to the introducer group for the user to be included.
    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_group_id' => $introducerGroup->id,
        ]);

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $introducerGroup->id,
    ]);

    $individual->introducerUsers()->attach($introducerUser);

    $introducerUser->groups()->attach($introducerGroup);

    Application::factory()
        ->won()
        ->has(Loan::factory()->noFinancedFees()->state([
            'product_type' => ProductType::PersonalLoan,
            'actual_required_loan_amount' => 25000.00,
            'actual_broker_commission_inc_gst' => 750.00,
        ]))
        ->create([
            'referred_by_id' => $introducerUser->id,
        ]);

    Application::factory()
        ->won()
        ->has(Loan::factory()->noFinancedFees()->state([
            'product_type' => ProductType::PersonalLoan,
            'actual_required_loan_amount' => 15000.00,
            'actual_broker_commission_inc_gst' => 250.00,
        ]))
        ->create([
            'referred_by_id' => $introducerUser->id,
        ]);

    // Exclude as it is not won.
    Application::factory()
        ->submitted()
        ->has(Loan::factory()->noFinancedFees()->state([
            'product_type' => ProductType::PersonalLoan,
            'actual_required_loan_amount' => 10000.00,
            'actual_broker_commission_inc_gst' => 200.00,
        ]))
        ->create([
            'referred_by_id' => $introducerUser->id,
        ]);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->introducerUsers->{0}->numberOfReferrals->toBe(3)
            ->introducerUsers->{0}->totalLending->value->toBe('40000.00')
            ->introducerUsers->{0}->totalCommissions->value->toBe('1000.00')
        );
});

it('returns the applications for an organisation introducer user', function () {
    $user = User::factory()->newcrm()->create();

    $introducerGroup = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    // The organisation must belong to the introducer group for the user to be included.
    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_group_id' => $introducerGroup->id,
        ]);

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $introducerGroup->id,
    ]);

    $individual->introducerUsers()->attach($introducerUser);

    $introducerUser->groups()->attach($introducerGroup);

    $application = Application::factory()
        ->submitted()
        ->withLoan()
        ->create([
            'referred_by_id' => $introducerUser->id,
        ]);

    // Exclude as this application is won.
    Application::factory()
        ->won()
        ->withLoan()
        ->create([
            'referred_by_id' => $introducerUser->id,
        ]);

    // Exclude as this application is not referred by a relevant user.
    Application::factory()
        ->submitted()
        ->withLoan()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->introducerUsers->{0}->applications->toHaveCount(1)
            ->introducerUsers->{0}->applications->{0}->id->toBe($application->id)
            ->introducerUsers->{0}->applications->{0}->toHaveKeys([
                'description',
                'assignedTo',
                'status',
                'lender',
                'lastUpdated',
                'productType',
            ])
        );
});

it('returns the application description when one is saved on a referred application', function () {
    $user = User::factory()->newcrm()->create();

    $introducerGroup = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_group_id' => $introducerGroup->id,
        ]);

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $introducerGroup->id,
    ]);

    $individual->introducerUsers()->attach($introducerUser);

    $introducerUser->groups()->attach($introducerGroup);

    Application::factory()
        ->submitted()
        ->withLoan()
        ->create([
            'referred_by_id' => $introducerUser->id,
            'description' => 'Custom deal description',
        ]);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->introducerUsers->{0}->applications->toHaveCount(1)
            ->introducerUsers->{0}->applications->{0}->description->toBe('Custom deal description')
        );
});

it('returns the loans for an organisation introducer user', function () {
    $user = User::factory()->newcrm()->create();

    $introducerGroup = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    // The organisation must belong to the introducer group for the user to be included.
    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_group_id' => $introducerGroup->id,
        ]);

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $introducerGroup->id,
    ]);

    $individual->introducerUsers()->attach($introducerUser);

    $introducerUser->groups()->attach($introducerGroup);

    $application = Application::factory()
        ->won()
        ->withLoan()
        ->create([
            'referred_by_id' => $introducerUser->id,
        ])
        ->refresh();

    // Exclude as this application is not won.
    Application::factory()
        ->submitted()
        ->withLoan()
        ->create([
            'referred_by_id' => $introducerUser->id,
        ]);

    // Exclude as this application is not referred by a relevant user.
    Application::factory()
        ->won()
        ->withLoan()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->introducerUsers->{0}->loans->toHaveCount(1)
            ->introducerUsers->{0}->loans->{0}->id->toBe($application->loan->id)
            ->introducerUsers->{0}->loans->{0}->toHaveKeys([
                'description',
                'assignedTo',
                'productType',
                'lender',
                'startDate',
                'maturityDate',
            ])
        );
});

it('can resolve if the individual is the principal agreement holder for an AFX group', function () {
    Saloon::fake(['*' => MockResponse::make([])]);

    $user = User::factory()->newcrm()->referralAgreementExecutor()->create();

    $user->defaultGroup->update([
        'address' => '123 Referral Hub Road',
        'suburb' => 'Adelaide',
        'state' => AuState::SA,
        'abn' => '00000000005',
        'phone' => '0400 000 005',
        'email' => 'referral-hub@nodifi.com.au',
    ]);

    $introducerGroup = Group::factory()
        ->afx()
        ->create([
            'destination_group_id' => $user->defaultGroup,
            'active' => true,
            'address' => '123 Referral Hub Road',
            'suburb' => 'Adelaide',
            'state' => AuState::SA,
            'abn' => '00000000005',
            'phone' => '0400 000 005',
            'email' => 'referral-hub@nodifi.com.au',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_group_id' => $introducerGroup->id,
        ]);

    $hub = ReferralHub::factory()->create([
        'group_id' => $user->defaultGroup->id,
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    $executorUser = User::factory()->active()->referralAgreementExecutor()->create([
        'default_group_id' => $introducerGroup->id,
        'created_at' => now(),
    ]);

    $individual->introducerUsers()->attach($executorUser);

    $executorUser->groups()->attach($introducerGroup);

    ReferralHubAgreementTerms::factory()->available()->create();
    app(ExecuteReferralHubAgreement::class)->__invoke(
        user: $executorUser,
        referralHub: $hub,
    );

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $introducerGroup->id,
        'created_at' => now()->subDay(),
    ]);

    $individual->introducerUsers()->attach($introducerUser);

    $introducerUser->groups()->attach($introducerGroup);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->introducerUsers->toHaveCount(2)
            ->introducerUsers->{0}->isPrincipalAgreementHolder->toBeTrue()
            ->introducerUsers->{1}->isPrincipalAgreementHolder->toBeFalse()
        );
});

it('returns the portal status for an AFX user.', function () {
    $user = User::factory()->newcrm()->create();

    $introducerGroup = Group::factory()
        ->afx()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    // The organisation must belong to the introducer group for the user to be included.
    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'introducer_group_id' => $introducerGroup->id,
        ]);

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $introducerGroup->id,
    ]);

    $individual->introducerUsers()->attach($introducerUser);

    $introducerUser->groups()->attach($introducerGroup);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->introducerUsers->{0}->portalAccountStatus->toBe(PortalAccountStatus::AFX->value)
        );
});
