<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\ReferralHubs\Actions\BulkResolveReferralHubAgreementsForApplications;
use App\User;
use Illuminate\Database\Eloquent;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->action = app(BulkResolveReferralHubAgreementsForApplications::class);
});

it('issues the same number of queries regardless of how many applications are passed in', function () {
    $introducer = User::factory()
        ->withDefaultGroup()
        ->create();

    $hub = ReferralHub::factory()->create();

    ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
        ->create([
            'group_id' => $introducer->defaultGroup->id,
            'referral_hub_id' => $hub->id,
            'executed_at' => Date::now()->subYear(),
        ]);

    $applications = Application::factory()
        ->count(10)
        ->create([
            'referred_to_id' => $hub->id,
            'referred_by_id' => $introducer->id,
        ])
        ->loadMissing(['referredTo', 'referredBy.defaultGroup']);

    $action = app(BulkResolveReferralHubAgreementsForApplications::class);

    $queriesFor = function (Collection $apps) use ($action): int {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $action->__invoke(applications: $apps);

        $count = count(DB::getQueryLog());
        DB::disableQueryLog();

        return $count;
    };

    $singleAppQueryCount = $queriesFor($applications->take(1));

    expect($singleAppQueryCount)->toBeGreaterThan(0)
        ->and($queriesFor($applications))->toBe($singleAppQueryCount);
});

it('selects the agreement that was active at each applications created_at', function () {
    $introducer = User::factory()
        ->withDefaultGroup()
        ->create();

    $hub = ReferralHub::factory()->create();

    $oldAgreement = ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
        ->create([
            'group_id' => $introducer->defaultGroup->id,
            'referral_hub_id' => $hub->id,
            'executed_at' => Date::parse('2023-01-01'),
            'terminated_at' => Date::parse('2024-01-01'),
        ]);

    $currentAgreement = ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
        ->create([
            'group_id' => $introducer->defaultGroup->id,
            'referral_hub_id' => $hub->id,
            'executed_at' => Date::parse('2024-01-02'),
            'terminated_at' => null,
        ]);

    Date::setTestNow('2023-06-01');

    $oldApplication = Application::factory()->create([
        'referred_to_id' => $hub->id,
        'referred_by_id' => $introducer->id,
    ]);

    Date::setTestNow('2025-06-01');

    $currentApplication = Application::factory()->create([
        'referred_to_id' => $hub->id,
        'referred_by_id' => $introducer->id,
    ]);

    Date::setTestNow();

    $applications = Eloquent\Collection::make([$oldApplication, $currentApplication])
        ->loadMissing(['referredTo', 'referredBy.defaultGroup']);

    $result = $this->action->__invoke($applications);

    expect($result->get($oldApplication->id)?->id)->toBe($oldAgreement->id)
        ->and($result->get($currentApplication->id)?->id)->toBe($currentAgreement->id);
});

it('resolves agreements across multiple distinct hub and group combinations', function () {
    $introducerA = User::factory()
        ->withDefaultGroup()
        ->create();

    $introducerB = User::factory()
        ->withDefaultGroup()
        ->create();

    $hubA = ReferralHub::factory()->create();
    $hubB = ReferralHub::factory()->create();

    $agreementA = ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
        ->create([
            'group_id' => $introducerA->defaultGroup->id,
            'referral_hub_id' => $hubA->id,
            'executed_at' => Date::now()->subYear(),
        ]);

    $agreementB = ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
        ->create([
            'group_id' => $introducerB->defaultGroup->id,
            'referral_hub_id' => $hubB->id,
            'executed_at' => Date::now()->subYear(),
        ]);

    // Noise: an agreement for a pair no application references
    ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
        ->create([
            'group_id' => $introducerA->defaultGroup->id,
            'referral_hub_id' => $hubB->id,
            'executed_at' => Date::now()->subYear(),
        ]);

    $appA = Application::factory()->create([
        'referred_to_id' => $hubA->id,
        'referred_by_id' => $introducerA->id,
    ]);

    $appB = Application::factory()->create([
        'referred_to_id' => $hubB->id,
        'referred_by_id' => $introducerB->id,
    ]);

    $applications = Eloquent\Collection::make([$appA, $appB])
        ->loadMissing(['referredTo', 'referredBy.defaultGroup']);

    $result = $this->action->__invoke(applications: $applications);

    expect($result->get($appA->id)?->id)->toBe($agreementA->id)
        ->and($result->get($appB->id)?->id)->toBe($agreementB->id);
});
