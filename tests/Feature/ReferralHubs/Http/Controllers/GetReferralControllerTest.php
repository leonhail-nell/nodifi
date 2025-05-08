<?php

declare(strict_types=1);

use App\Enums\ClientApi\Scope;
use App\Enums\RequestHeader;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\ReferralHubs\Http\Controllers\GetReferralController;
use App\User;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetReferralController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('client.referrals.get', [
            'referral' => Application::factory()->create()->guid,
        ]))
            ->assertUnauthorized();
    });

    it('rejects an authenticated user using a client token without the correct scope', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: []);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'referrer@nodifi.test',
        ]);

        getJson(
            uri: route('client.referrals.get', [
                'referral' => Application::factory()->create([
                    'referred_by_id' => $user->id,
                ])->guid,
            ]), headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )->assertForbidden();
    });

    it('rejects an authenticated user with the correct scope if not referrer/owner of application', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            Scope::SubmitReferral->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'referrer@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        getJson(
            uri: route('client.referrals.get', [
                'referral' => Application::factory()->create()->guid,
            ]), headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )->assertForbidden();
    });

    it('allows an authenticated user with the correct scope to see status of their application', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            Scope::SubmitReferral->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'referrer@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        $application = Application::factory()->approved()->owned()->create([
            'guid' => '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98',
            'referred_by_id' => $user->id,
        ]);

        getJson(
            uri: route('client.referrals.get', [
                'referral' => $application->guid,
            ]), headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->status->toBe(ApplicationStatus::approved()->label)
                ->stage->toBe(ApplicationStage::active()->label)
                ->broker_email->toBe($application->owner?->email)
                ->broker_name->toBe($application->owner?->name)
                ->broker_phone->toBe($application->owner?->phone)
                ->guid->toBe('21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98')
            );
    });
});
