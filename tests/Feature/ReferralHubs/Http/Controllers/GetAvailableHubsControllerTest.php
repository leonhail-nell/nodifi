<?php

declare(strict_types=1);

use App\Enums\ClientApi\Scope;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Leads\Enum\State;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Http\Controllers\GetAvailableHubsController;
use App\User;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class);

describe(GetAvailableHubsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(
            route('client.referrals.hubs')
        )->assertUnauthorized();
    });

    it('rejects a guest user with the correct scope set', function () {
        getJson(route('client.referrals.hubs'), $this->authenticateAsGuest(null, Scope::SubmitReferral))
            ->assertUnauthorized();
    });

    it('rejects an authenticated user personal access token without the correct scope', function () {
        getJson(route('client.referrals.hubs'), $this->authenticateAsPat($this->resolveActor('user')))
            ->assertForbidden();
    });

    it('throws for an authenticated user with the correct scope if they have no default group set', function () {
        withoutExceptionHandling();
        getJson(route('client.referrals.hubs'), $this->authenticateAsPat(User::factory()->create(), scopes: Scope::SubmitReferral));
    })->throws(RuntimeException::class);

    it('returns a validation error if the loan type provided is not a valid enum', function () {
        getJson(route('client.referrals.hubs', [
            'loan_type' => 'invalid',
        ]), $this->authenticateAsPat($this->resolveActor('user'), scopes: Scope::SubmitReferral))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('loan_type');
    });

    it('returns no hubs if the user has no agreements in place', function () {
        ReferralHub::factory()
            ->createMany(4);

        getJson(route('client.referrals.hubs'), $this->authenticateAsPat($this->resolveActor('user'), scopes: Scope::SubmitReferral))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))->toBeEmpty());
    });

    it('returns all available hubs which the user has an active agreement with', function () {
        $user = $this->resolveActor('user');

        $active = ReferralHub::factory()
            ->open()
            ->withReferralAgreementExecutor()
            ->createMany(4);

        $inactive = ReferralHub::factory()
            ->open()
            ->withReferralAgreementExecutor()
            ->create();

        $active->each(function (ReferralHub $hub) use ($user) {
            ReferralHubAgreement::factory()
                ->create([
                    'referral_hub_id' => $hub->id,
                    'group_id' => $user->defaultGroup->id,
                    'executed_at' => now(),
                    'executed_by_id' => $user->defaultGroup->referralAgreementExecutors()->first()->id,
                ]);
        });

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $inactive->id,
                'group_id' => $user->defaultGroup->id,
                'terminated_at' => '2023-01-01',
                'terminated_by_id' => $inactive->group->referralAgreementExecutors()->first()->id,
            ]);

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $inactive->id,
                'group_id' => $user->defaultGroup->id,
                'executed_at' => null,
                'executed_by_id' => null,
            ]);

        getJson(route('client.referrals.hubs'), $this->authenticateAsPat($this->resolveActor('user'), scopes: Scope::SubmitReferral))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->toHaveCount(4)
                ->and($response->json('data'))->each(
                    fn ($hub) => expect($hub)->id->not->toBe($inactive->id)
                )
            );
    });

    it('returns all available hubs which matches the hubs supported loan type provided', function () {
        $user = $this->resolveActor('user');

        $novatedLease = ReferralHub::factory()
            ->open()
            ->withLoanType(ReferralHubLoanType::NovatedLease)
            ->withReferralAgreementExecutor()
            ->createMany(4);

        $novatedLease->each(function (ReferralHub $hub) use ($user) {
            ReferralHubAgreement::factory()
                ->create([
                    'referral_hub_id' => $hub->id,
                    'group_id' => $user->defaultGroup->id,
                    'executed_at' => now(),
                    'executed_by_id' => $user->defaultGroup->referralAgreementExecutors()->first()->id,
                ]);
        });

        $supportedTypes = ReferralHub::factory()
            ->open()
            ->withReferralAgreementExecutor()
            ->withLoanType(ReferralHubLoanType::CommercialAsset)
            ->create();

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $supportedTypes->id,
                'group_id' => $user->defaultGroup->id,
                'executed_at' => now(),
                'executed_by_id' => $user->defaultGroup->referralAgreementExecutors()->first()->id,
            ]);

        getJson(route('client.referrals.hubs', [
            'loan_type' => ReferralHubLoanType::CommercialAsset->value,
        ]), $this->authenticateAsPat($this->resolveActor('user'), scopes: Scope::SubmitReferral))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->toHaveCount(1)
                ->and($response->json('data'))->{0}->id->toBe($supportedTypes->id)
            );
    });

    it('returns all available hubs which matches the hubs operating states provided', function () {
        $user = $this->resolveActor('user');

        $noStates = ReferralHub::factory()
            ->open()
            ->withReferralAgreementExecutor()
            ->createMany(4);

        $noStates->each(function (ReferralHub $hub) use ($user) {
            ReferralHubAgreement::factory()
                ->create([
                    'referral_hub_id' => $hub->id,
                    'group_id' => $user->defaultGroup->id,
                    'executed_at' => now(),
                    'executed_by_id' => $user->defaultGroup->referralAgreementExecutors()->first()->id,
                ]);
        });

        $supportedState = ReferralHub::factory()
            ->open()
            ->withReferralAgreementExecutor()
            ->withLoanType(ReferralHubLoanType::CommercialAsset)
            ->create([
                'states' => [State::VIC->value],
            ]);

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $supportedState->id,
                'group_id' => $user->defaultGroup->id,
                'executed_at' => now(),
                'executed_by_id' => $user->defaultGroup->referralAgreementExecutors()->first()->id,
            ]);

        getJson(route('client.referrals.hubs', [
            'state' => State::VIC->value,
        ]), $this->authenticateAsPat($this->resolveActor('user'), scopes: Scope::SubmitReferral))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->toHaveCount(1)
                ->and($response->json('data'))->{0}->id->toBe($supportedState->id)
            );
    });
});
