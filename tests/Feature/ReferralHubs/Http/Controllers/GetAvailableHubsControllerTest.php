<?php

declare(strict_types=1);

use App\Enums\ClientApi\Scope;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Enums\RequestHeader;
use App\Leads\Enum\State;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Http\Controllers\GetAvailableHubsController;
use App\User;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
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

    it('rejects an authenticated client token without the correct scope', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: []);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'referrer@nodifi.test',
        ]);

        getJson(
            uri: route('client.referrals.hubs'),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )
            ->assertForbidden();
    });

    it('throws for an authenticated user with the correct scope if they have no default group set', function () {
        withoutExceptionHandling();

        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [Scope::SubmitReferral->value]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'referrer@nodifi.test',
        ]);

        getJson(
            uri: route('client.referrals.hubs'),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        );
    })->throws(RuntimeException::class);

    it('returns a validation error if the loan type provided is not a valid enum', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [Scope::SubmitReferral->value]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'referrer@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        getJson(
            uri: route('client.referrals.hubs', [
                'loan_type' => 'invalid',
            ]), headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('loan_type');
    });

    it('returns no hubs if the user has no agreements in place', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [Scope::SubmitReferral->value]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'referrer@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        ReferralHub::factory()
            ->createMany(4);

        getJson(
            uri: route('client.referrals.hubs'),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))->toBeEmpty());
    });

    it('returns all available hubs which the user has an active agreement with', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [Scope::SubmitReferral->value]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'referrer@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        User::factory()->active()->hasAttached($group)
            ->referralAgreementExecutor()
            ->create([
                'email' => 'referrer@nodifi.test',
                'default_group_id' => $group->id,
            ]);

        $active = ReferralHub::factory()
            ->open()
            ->withReferralAgreementExecutor()
            ->createMany(4);

        $inactive = ReferralHub::factory()
            ->open()
            ->withReferralAgreementExecutor()
            ->create();

        $active->each(function (ReferralHub $hub) use ($user, $group) {
            ReferralHubAgreement::factory()
                ->create([
                    'referral_hub_id' => $hub->id,
                    'group_id' => $group->id,
                    'executed_at' => now(),
                    'executed_by_id' => $user->defaultGroup->referralAgreementExecutors()->first()->id,
                ]);
        });

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $inactive->id,
                'group_id' => $group->id,
                'terminated_at' => '2023-01-01',
                'terminated_by_id' => $inactive->group->referralAgreementExecutors()->first()->id,
            ]);

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $inactive->id,
                'group_id' => $group->id,
                'executed_at' => null,
                'executed_by_id' => null,
            ]);

        getJson(
            uri: route('client.referrals.hubs'),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->toHaveCount(4)
                ->and($response->json('data'))->each(
                    fn ($hub) => expect($hub)->id->not->toBe($inactive->id)
                )
            );
    });

    it('returns all available hubs which matches the hubs supported loan type provided', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [Scope::SubmitReferral->value]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'referrer@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        User::factory()->active()->hasAttached($group)
            ->referralAgreementExecutor()
            ->create([
                'email' => 'referrer@nodifi.test',
                'default_group_id' => $group->id,
            ]);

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

        getJson(
            uri: route('client.referrals.hubs', [
                'loan_type' => ReferralHubLoanType::CommercialAsset->value,
            ]),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->toHaveCount(1)
                ->and($response->json('data'))->{0}->id->toBe($supportedTypes->id)
            );
    });

    it('returns all available hubs which matches the hubs operating states provided', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [Scope::SubmitReferral->value]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'referrer@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        User::factory()->active()->hasAttached($group)
            ->referralAgreementExecutor()
            ->create([
                'email' => 'referrer@nodifi.test',
                'default_group_id' => $group->id,
            ]);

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

        getJson(uri: route('client.referrals.hubs', [
            'state' => State::VIC->value,
        ]), headers: [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
            RequestHeader::RequestId->value => '1CMjP3WQ8fQ8t2pHBRGMvn',
        ]
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->toHaveCount(1)
                ->and($response->json('data'))->{0}->id->toBe($supportedState->id)
            );
    });
});
