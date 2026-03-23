<?php

declare(strict_types=1);

use App\Enums\ClientApi\Scope;
use App\Enums\RequestHeader;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\ReferralHubs\Http\Controllers\GetReferralNotesController;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetReferralNotesController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('client.referrals.notes', [
            'referral' => Application::factory()->create()->guid,
        ]))
            ->assertUnauthorized();
    });

    it('rejects an authenticated user client token without the correct scope', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: []);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'referrer@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        getJson(
            uri: route('client.referrals.notes', [
                'referral' => Application::factory()->create([
                    'referred_by_id' => $user->id,
                ])->guid,
            ]),
            headers: [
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
            uri: route('client.referrals.notes', [
                'referral' => Application::factory()->create()->guid,
            ]),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )->assertForbidden();
    });

    it('allows an authenticated user with the correct scope to view an empty detailed notes list', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            Scope::SubmitReferral->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'first_name' => 'test',
            'last_name' => 'referrer',
            'email' => 'referrer@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        $application = Application::factory()->approved()->create([
            'guid' => '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98',
            'referred_by_id' => $user->id,
        ]);

        getJson(
            uri: route('client.referrals.notes', ['referral' => $application->guid]),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))->toBeEmpty());
    });

    it('allows an authenticated user with the correct scope to view detailed notes', function () {
        Date::setTestNow('2025-01-01 00:00:00');

        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            Scope::SubmitReferral->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'first_name' => 'test',
            'last_name' => 'referrer',
            'email' => 'referrer@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        $application = Application::factory()->approved()->create([
            'guid' => '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98',
            'referred_by_id' => $user->id,
        ]);

        $application->brokerNotes()->createMany([
            [
                'id' => '1',
                'created_by_id' => $user->id,
                'content' => 'A really important note',
                'subject' => 'A really important note',
                'public' => true,
            ],
            [
                'id' => '2',
                'created_by_id' => $user->id,
                'content' => 'Another really important note',
                'subject' => 'Another really important note',
                'public' => true,
            ],
        ]);

        getJson(
            uri: route('client.referrals.notes', ['referral' => $application->guid]),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->count('data', 2)
                ->has('data.0', fn (AssertableJson $json) => $json
                    ->where('id', '1')
                    ->where('application_id', '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98')
                    ->where('created_by', 'test referrer')
                    ->where('created_by_email', 'referrer@nodifi.test')
                    ->where('created_at', '2025-01-01T00:00:00+10:30')
                    ->where('content', 'A really important note')
                    ->where('subject', 'A really important note')
                )
                ->has('data.1', fn (AssertableJson $json) => $json
                    ->where('id', '2')
                    ->where('application_id', '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98')
                    ->where('created_by', 'test referrer')
                    ->where('created_by_email', 'referrer@nodifi.test')
                    ->where('created_at', '2025-01-01T00:00:00+10:30')
                    ->where('content', 'Another really important note')
                    ->where('subject', 'Another really important note')
                )
            );
    });

    it('allows an authenticated user with the correct scope to view only public notes', function () {
        Date::setTestNow('2025-01-01 00:00:00');

        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            Scope::SubmitReferral->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'first_name' => 'test',
            'last_name' => 'referrer',
            'email' => 'referrer@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        $application = Application::factory()->approved()->create([
            'guid' => '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98',
            'referred_by_id' => $user->id,
        ]);

        $application->brokerNotes()->createMany([
            [
                'id' => '1',
                'created_by_id' => $user->id,
                'content' => 'A really important note',
                'public' => true,
            ],
            [
                'id' => '2',
                'created_by_id' => $user->id,
                'content' => 'A private note',
                'public' => false,
            ],
            [
                'id' => '3',
                'created_by_id' => $user->id,
                'content' => 'Another really important note',
                'public' => true,
            ],
        ]);

        getJson(
            uri: route('client.referrals.notes', ['referral' => $application->guid]),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->count('data', 2)
                ->has('data.0', fn (AssertableJson $json) => $json
                    ->where('id', '1')
                    ->where('application_id', '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98')
                    ->where('created_by', 'test referrer')
                    ->where('created_by_email', 'referrer@nodifi.test')
                    ->where('created_at', '2025-01-01T00:00:00+10:30')
                    ->where('content', 'A really important note')
                    ->where('subject', '')
                )
                ->has('data.1', fn (AssertableJson $json) => $json
                    ->where('id', '3')
                    ->where('application_id', '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98')
                    ->where('created_by', 'test referrer')
                    ->where('created_by_email', 'referrer@nodifi.test')
                    ->where('created_at', '2025-01-01T00:00:00+10:30')
                    ->where('content', 'Another really important note')
                    ->where('subject', '')
                )
            );
    });
});
