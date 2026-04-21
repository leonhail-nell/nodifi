<?php

declare(strict_types=1);

use App\Crm\Actions\Reports\FinancialYearNetCommissionReport;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\Nodifi\Enum\Values\LoanType;
use App\User;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('groups net commissions by introducer group name within the application created_at month', function () {
    Date::setTestNow('2026-03-11');

    $brokerUser = User::factory()->newcrm()->create();

    $introducerA = User::factory()
        ->active()
        ->withDefaultGroup(['name' => 'Finance Co'])
        ->create();

    $agreementA = ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
        ->create([
            'group_id' => $introducerA->defaultGroup->id,
            'executed_at' => '2020-01-01',
        ]);

    $introducerB = User::factory()
        ->active()
        ->withDefaultGroup(['name' => 'Loans Inc'])
        ->create();

    $agreementB = ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
        ->create([
            'group_id' => $introducerB->defaultGroup->id,
            'executed_at' => '2020-01-01',
        ]);

    tap(
        Application::factory()->settled()->withTickNFlick()->create([
            'group_id' => $brokerUser->defaultGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_to_id' => $agreementA->referral_hub_id,
            'referred_by_id' => $introducerA->id,
            'settlement_date' => '2026-03-15',
            'created_at' => '2026-03-01',
        ]),
        fn (Application $application) => $application->loan()->createQuietly([
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::No->value,
            'actual_broker_commission_inc_gst' => 1100,
            'actual_broker_fee' => 0,
            'actual_lender_rebate' => 0,
            'actual_partner_split' => null,
        ]),
    );

    tap(
        Application::factory()->settled()->withTickNFlick()->create([
            'group_id' => $brokerUser->defaultGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_to_id' => $agreementA->referral_hub_id,
            'referred_by_id' => $introducerA->id,
            'settlement_date' => '2026-03-20',
            'created_at' => '2026-03-10',
        ]),
        fn (Application $application) => $application->loan()->createQuietly([
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::No->value,
            'actual_broker_commission_inc_gst' => 1100,
            'actual_broker_fee' => 0,
            'actual_lender_rebate' => 0,
            'actual_partner_split' => null,
        ]),
    );

    tap(
        Application::factory()->settled()->withTickNFlick()->create([
            'group_id' => $brokerUser->defaultGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_to_id' => $agreementB->referral_hub_id,
            'referred_by_id' => $introducerB->id,
            'settlement_date' => '2026-03-22',
            'created_at' => '2026-03-08',
        ]),
        fn (Application $application) => $application->loan()->createQuietly([
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::No->value,
            'actual_broker_commission_inc_gst' => 1100,
            'actual_broker_fee' => 0,
            'actual_lender_rebate' => 0,
            'actual_partner_split' => null,
        ]),
    );

    $result = app(FinancialYearNetCommissionReport::class)->__invoke(
        brokerGroup: $brokerUser->defaultGroup,
    );

    expect($result)->toEqual([
        ['Jul', []],
        ['Aug', []],
        ['Sep', []],
        ['Oct', []],
        ['Nov', []],
        ['Dec', []],
        ['Jan', []],
        ['Feb', []],
        ['Mar', [
            ['Finance Co', 1800.0],
            ['Loans Inc', 900.0],
        ]],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});

it('appends a last financial year bucket when there are net commissions in the previous financial year', function () {
    Date::setTestNow('2026-03-11');

    $brokerUser = User::factory()->newcrm()->create();

    $introducer = User::factory()
        ->active()
        ->withDefaultGroup(['name' => 'Finance Co'])
        ->create();

    $agreement = ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
        ->create([
            'group_id' => $introducer->defaultGroup->id,
            'executed_at' => '2020-01-01',
        ]);

    tap(
        Application::factory()->settled()->withTickNFlick()->create([
            'group_id' => $brokerUser->defaultGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_to_id' => $agreement->referral_hub_id,
            'referred_by_id' => $introducer->id,
            'settlement_date' => '2026-02-15',
            'created_at' => '2026-02-01',
        ]),
        fn (Application $application) => $application->loan()->createQuietly([
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::No->value,
            'actual_broker_commission_inc_gst' => 1100,
            'actual_broker_fee' => 0,
            'actual_lender_rebate' => 0,
            'actual_partner_split' => null,
        ]),
    );

    tap(
        Application::factory()->settled()->withTickNFlick()->create([
            'group_id' => $brokerUser->defaultGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_to_id' => $agreement->referral_hub_id,
            'referred_by_id' => $introducer->id,
            'settlement_date' => '2025-02-15',
            'created_at' => '2025-02-01',
        ]),
        fn (Application $application) => $application->loan()->createQuietly([
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::No->value,
            'actual_broker_commission_inc_gst' => 1100,
            'actual_broker_fee' => 0,
            'actual_lender_rebate' => 0,
            'actual_partner_split' => null,
        ]),
    );

    $result = app(FinancialYearNetCommissionReport::class)->__invoke(
        brokerGroup: $brokerUser->defaultGroup,
    );

    expect($result)->toEqual([
        ['Jul', []],
        ['Aug', []],
        ['Sep', []],
        ['Oct', []],
        ['Nov', []],
        ['Dec', []],
        ['Jan', []],
        ['Feb', [
            ['Finance Co', 900.0],
            ['Last Financial Year', 900.0],
        ]],
        ['Mar', []],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});

it('omits the last financial year bucket when its total is zero', function () {
    Date::setTestNow('2026-03-11');

    $brokerUser = User::factory()->newcrm()->create();

    $introducer = User::factory()
        ->active()
        ->withDefaultGroup(['name' => 'Finance Co'])
        ->create();

    $agreement = ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
        ->create([
            'group_id' => $introducer->defaultGroup->id,
            'executed_at' => '2020-01-01',
        ]);

    tap(
        Application::factory()->settled()->withTickNFlick()->create([
            'group_id' => $brokerUser->defaultGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_to_id' => $agreement->referral_hub_id,
            'referred_by_id' => $introducer->id,
            'settlement_date' => '2026-02-15',
            'created_at' => '2026-02-01',
        ]),
        fn (Application $application) => $application->loan()->createQuietly([
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::No->value,
            'actual_broker_commission_inc_gst' => 1100,
            'actual_broker_fee' => 0,
            'actual_lender_rebate' => 0,
            'actual_partner_split' => null,
        ]),
    );

    $result = app(FinancialYearNetCommissionReport::class)->__invoke(
        brokerGroup: $brokerUser->defaultGroup,
    );

    expect($result)->toEqual([
        ['Jul', []],
        ['Aug', []],
        ['Sep', []],
        ['Oct', []],
        ['Nov', []],
        ['Dec', []],
        ['Jan', []],
        ['Feb', [
            ['Finance Co', 900.0],
        ]],
        ['Mar', []],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});

it('filters results to the specified introducer groups', function () {
    Date::setTestNow('2026-03-11');

    $brokerUser = User::factory()->newcrm()->create();

    $introducerA = User::factory()
        ->active()
        ->withDefaultGroup(['name' => 'Finance Co'])
        ->create();

    $agreementA = ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
        ->create([
            'group_id' => $introducerA->defaultGroup->id,
            'executed_at' => '2020-01-01',
        ]);

    $introducerB = User::factory()
        ->active()
        ->withDefaultGroup(['name' => 'Loans Inc'])
        ->create();

    $agreementB = ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
        ->create([
            'group_id' => $introducerB->defaultGroup->id,
            'executed_at' => '2020-01-01',
        ]);

    tap(
        Application::factory()->settled()->withTickNFlick()->create([
            'group_id' => $brokerUser->defaultGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_to_id' => $agreementA->referral_hub_id,
            'referred_by_id' => $introducerA->id,
            'settlement_date' => '2026-03-15',
            'created_at' => '2026-03-01',
        ]),
        fn (Application $application) => $application->loan()->createQuietly([
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::No->value,
            'actual_broker_commission_inc_gst' => 1100,
            'actual_broker_fee' => 0,
            'actual_lender_rebate' => 0,
            'actual_partner_split' => null,
        ]),
    );

    tap(
        Application::factory()->settled()->withTickNFlick()->create([
            'group_id' => $brokerUser->defaultGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_to_id' => $agreementB->referral_hub_id,
            'referred_by_id' => $introducerB->id,
            'settlement_date' => '2026-03-20',
            'created_at' => '2026-03-05',
        ]),
        fn (Application $application) => $application->loan()->createQuietly([
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::No->value,
            'actual_broker_commission_inc_gst' => 1100,
            'actual_broker_fee' => 0,
            'actual_lender_rebate' => 0,
            'actual_partner_split' => null,
        ]),
    );

    $result = app(FinancialYearNetCommissionReport::class)->__invoke(
        brokerGroup: $brokerUser->defaultGroup,
        introducerGroups: collect([$introducerA->defaultGroup]),
    );

    expect($result)->toEqual([
        ['Jul', []],
        ['Aug', []],
        ['Sep', []],
        ['Oct', []],
        ['Nov', []],
        ['Dec', []],
        ['Jan', []],
        ['Feb', []],
        ['Mar', [
            ['Finance Co', 900.0],
        ]],
        ['Apr', []],
        ['May', []],
        ['Jun', []],
    ]);
});
