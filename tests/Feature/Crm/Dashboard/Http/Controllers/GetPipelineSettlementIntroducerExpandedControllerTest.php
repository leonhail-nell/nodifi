<?php

declare(strict_types=1);

use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Enums\FinancialMethod;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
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

it('returns AFX settlements grouped by introducer with partner splits', function () {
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
        ->won()
        ->withLoan([
            'actual_partner_split' => 220,
        ])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
            'referred_by_id' => $introducerUser->id,
            'referred_to_id' => $referralHub->id,
            'settlement_date' => '2026-03-10',
        ]);

    getJson(route('api.v2.crm-dashboard.introducer.pipeline.settlements.expanded', [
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
        ->won()
        ->withLoan()
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
            'referred_by_id' => $introducerUser->id,
            'referred_to_id' => $referralHub->id,
            'settlement_date' => '2026-03-10',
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

    getJson(route('api.v2.crm-dashboard.introducer.pipeline.settlements.expanded', [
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

it('returns last month settlements', function () {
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
        ->won()
        ->withLoan()
        ->create([
            'group_id' => $this->brokerGroup->id,
            'owner_user_id' => $this->broker->id,
            'referred_by_id' => $introducerUser->id,
            'referred_to_id' => $referralHub->id,
            'settlement_date' => '2026-02-15',
        ]);

    getJson(route('api.v2.crm-dashboard.introducer.pipeline.settlements.expanded', [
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
