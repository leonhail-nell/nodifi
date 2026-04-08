<?php

declare(strict_types=1);

use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Enums\FinancialMethod;
use App\Enums\Platform;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Crm\Organisation;
use App\User;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = User::factory()
        ->groupAppManager()
        ->newcrm()
        ->create();

    $this->broker->defaultGroup()->associate($this->brokerGroup)->save();
    $this->broker->groups()->attach($this->brokerGroup);

    actingAs($this->broker);

    Date::setTestNow('2026-03-15');
});

it('returns AFX not settled applications grouped by introducer with partner splits', function () {
    $referralHub = ReferralHub::factory()->create([
        'group_id' => $this->brokerGroup->id,
        'available' => true,
    ]);

    $afxGroup = Group::factory()
        ->afx()
        ->create(['name' => 'AFX Corp']);

    ReferralHubAgreement::factory()->create([
        'referral_hub_id' => $referralHub->id,
        'group_id' => $afxGroup->id,
    ]);

    $introducerUser = User::factory()
        ->active()
        ->create(['default_group_id' => $afxGroup->id]);

    $application = Application::factory()
        ->approved()
        ->withLoan([
            'estimated_settlement' => '2026-03-20',
            'actual_partner_split' => 220,
        ])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
            'referred_by_id' => $introducerUser->id,
            'referred_to_id' => $referralHub->id,
        ]);

    getJson(route('api.v2.crm-dashboard.introducer.pipeline.not-settled.expanded', [
        'introducerType' => IntroducerFilterType::Afx->value,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('totalRecords', 1)
            ->has('introducers', 1, fn (AssertableJson $json) => $json
                ->where('introducerId', $afxGroup->id)
                ->where('introducerName', 'AFX Corp')
                ->where('totalRecords', 1)
                ->has('totalOriginationFee')
                ->has('totalLenderRebate')
                ->has('totalBrokerage')
                ->has('totalCommission')
                ->has('totalNaf')
                ->has('deals', 1, fn (AssertableJson $json) => $json
                    ->where('id', $application->id)
                    ->where('introducerId', $afxGroup->id)
                    ->where('introducerName', 'AFX Corp')
                    ->where('introducerContact', $introducerUser->name)
                    ->has('partnerSplit')
                    ->has('netCommission')
                    ->etc()
                )
            )
            ->etc()
        );
});

it('returns the expected deal data structure and commission values', function () {
    $referralHub = ReferralHub::factory()->create([
        'group_id' => $this->brokerGroup->id,
        'available' => true,
    ]);

    $afxGroup = Group::factory()
        ->afx()
        ->create(['name' => 'AFX Finance']);

    ReferralHubAgreement::factory()->create([
        'referral_hub_id' => $referralHub->id,
        'group_id' => $afxGroup->id,
    ]);

    $introducerUser = User::factory()
        ->active()
        ->create(['default_group_id' => $afxGroup->id]);

    $application = Application::factory()
        ->approved()
        ->withLoan([
            'estimated_settlement' => '2026-03-20',
        ])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
            'referred_by_id' => $introducerUser->id,
            'referred_to_id' => $referralHub->id,
            'enquiry_reference' => 'YY-1234',
        ]);

    $application->loan->forceFill([
        'actual_broker_fee' => 1_100.00,
        'actual_lender_rebate' => 550.00,
        'actual_broker_commission_inc_gst' => 1_210.00,
        'actual_lender_reference' => 'REF456',
        'actual_partner_split' => 330.00,
        'brokerage_method' => FinancialMethod::Dollar->value,
    ])->save();

    getJson(route('api.v2.crm-dashboard.introducer.pipeline.not-settled.expanded', [
        'introducerType' => IntroducerFilterType::Afx->value,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('totalRecords', 1)
            ->has('introducers', 1, fn (AssertableJson $json) => $json
                ->has('deals', 1, fn (AssertableJson $json) => $json
                    ->where('enquiryNumber', 'YY-1234')
                    ->where('lenderReference', 'REF456')
                    ->has('originationFee')
                    ->has('lenderRebate')
                    ->has('brokerage')
                    ->has('totalCommission')
                    ->has('naf')
                    ->has('partnerSplit', fn (AssertableJson $json) => $json
                        ->where('value', '300.00')
                        ->where('currency', '$300.00')
                    )
                    ->has('netCommission')
                    ->etc()
                )
                ->etc()
            )
            ->etc()
        );
});

it('returns last month not settled applications', function () {
    $referralHub = ReferralHub::factory()->create([
        'group_id' => $this->brokerGroup->id,
        'available' => true,
    ]);

    $afxGroup = Group::factory()
        ->afx()
        ->create();

    ReferralHubAgreement::factory()->create([
        'referral_hub_id' => $referralHub->id,
        'group_id' => $afxGroup->id,
    ]);

    $introducerUser = User::factory()
        ->active()
        ->create(['default_group_id' => $afxGroup->id]);

    Application::factory()
        ->approved()
        ->withLoan([
            'estimated_settlement' => '2026-02-15',
        ])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
            'referred_by_id' => $introducerUser->id,
            'referred_to_id' => $referralHub->id,
        ]);

    getJson(route('api.v2.crm-dashboard.introducer.pipeline.not-settled.expanded', [
        'introducerType' => IntroducerFilterType::Afx->value,
        'lastMonth' => 1,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('totalRecords', 1)
            ->has('introducers', 1)
            ->etc()
        );
});

it('returns private introducer not settled applications without partner splits', function () {
    $introducerGroup = Group::factory()
        ->create([
            'name' => 'Finance Co',
            'destination_group_id' => $this->brokerGroup->id,
            'platform' => Platform::IntroducerPortal,
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create(['introducer_group_id' => $introducerGroup->id]);

    $introducerUser = User::factory()
        ->active()
        ->create(['default_group_id' => $introducerGroup->id]);

    $application = Application::factory()
        ->approved()
        ->withLoan([
            'estimated_settlement' => '2026-03-20',
        ])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
            'referred_by_id' => $introducerUser->id,
            'referred_to_id' => null,
        ]);

    getJson(route('api.v2.crm-dashboard.introducer.pipeline.not-settled.expanded', [
        'introducerType' => IntroducerFilterType::PrivateIntroducer->value,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('totalRecords', 1)
            ->has('introducers', 1, fn (AssertableJson $json) => $json
                ->where('introducerId', $introducerGroup->id)
                ->where('introducerName', 'Finance Co')
                ->where('totalRecords', 1)
                ->has('totalOriginationFee')
                ->has('totalLenderRebate')
                ->has('totalBrokerage')
                ->has('totalCommission')
                ->has('totalNaf')
                ->has('deals', 1, fn (AssertableJson $json) => $json
                    ->where('id', $application->id)
                    ->where('partnerSplit', null)
                    ->where('netCommission', null)
                    ->etc()
                )
            )
            ->etc()
        );
});

it('excludes applications with estimated settlement outside the current month', function () {
    $introducerGroup = Group::factory()
        ->create([
            'destination_group_id' => $this->brokerGroup->id,
            'platform' => Platform::IntroducerPortal,
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create(['introducer_group_id' => $introducerGroup->id]);

    $introducerUser = User::factory()
        ->active()
        ->create(['default_group_id' => $introducerGroup->id]);

    Application::factory()
        ->approved()
        ->withLoan([
            'estimated_settlement' => '2026-04-15',
        ])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
            'referred_by_id' => $introducerUser->id,
            'referred_to_id' => null,
        ]);

    getJson(route('api.v2.crm-dashboard.introducer.pipeline.not-settled.expanded', [
        'introducerType' => IntroducerFilterType::PrivateIntroducer->value,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('totalRecords', 0)
            ->has('introducers', 0)
            ->etc()
        );
});

it('returns both AFX and private introducer results', function () {
    $privateGroup = Group::factory()
        ->create([
            'name' => 'Private Co',
            'destination_group_id' => $this->brokerGroup->id,
            'platform' => Platform::IntroducerPortal,
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create(['introducer_group_id' => $privateGroup->id]);

    $privateUser = User::factory()
        ->active()
        ->create(['default_group_id' => $privateGroup->id]);

    $referralHub = ReferralHub::factory()->create([
        'group_id' => $this->brokerGroup->id,
        'available' => true,
    ]);

    $afxGroup = Group::factory()
        ->afx()
        ->create(['name' => 'AFX Co']);

    ReferralHubAgreement::factory()->create([
        'referral_hub_id' => $referralHub->id,
        'group_id' => $afxGroup->id,
    ]);

    $afxUser = User::factory()
        ->active()
        ->create(['default_group_id' => $afxGroup->id]);

    Application::factory()
        ->approved()
        ->withLoan([
            'estimated_settlement' => '2026-03-20',
        ])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
            'referred_by_id' => $privateUser->id,
            'referred_to_id' => null,
        ]);

    Application::factory()
        ->approved()
        ->withLoan([
            'estimated_settlement' => '2026-03-20',
        ])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
            'referred_by_id' => $afxUser->id,
            'referred_to_id' => $referralHub->id,
        ]);

    getJson(route('api.v2.crm-dashboard.introducer.pipeline.not-settled.expanded', [
        'introducerType' => IntroducerFilterType::Both->value,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('totalRecords', 2)
            ->has('introducers', 2)
            ->etc()
        );
});
