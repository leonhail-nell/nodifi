<?php

declare(strict_types=1);

use App\Enums\ClientApi\Scope;
use App\Enums\RequestHeader;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\ReferralHubs\Http\Controllers\GetReferralNoteController;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetReferralNoteController::class, function () {
    it('authenticates the endpoint', function () {
        $application = Application::factory()->create();

        $note = $application->brokerNotes()->create([
            'created_by_id' => $this->resolveActor('user')->id,
            'content' => 'Another really important note',
            'public' => true,
        ]);

        getJson(route('client.referrals.notes.show', [
            'referral' => $application->guid,
            'brokerNote' => $note->id,
        ]))->assertUnauthorized();
    });

    it('scopes to prevent access to incorrect referral', function () {
        $application = Application::factory()->create();

        $note = $application->brokerNotes()->create([
            'created_by_id' => $this->resolveActor('user')->id,
            'content' => 'Another really important note',
            'public' => true,
        ]);

        getJson(route('client.referrals.notes.show', [
            'referral' => Application::factory()->create()->guid,
            'brokerNote' => $note->id,
        ]))->assertNotFound();
    });

    it('rejects an authenticated user client token without the correct scope', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: []);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'referrer@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        $application = Application::factory()->create();

        $note = $application->brokerNotes()->create([
            'created_by_id' => $user->id,
            'content' => 'Another really important note',
            'public' => true,
        ]);

        getJson(
            uri: route('client.referrals.notes.show', [
                'referral' => $application->guid,
                'brokerNote' => $note->id,
            ]),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])->assertForbidden();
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

        $application = Application::factory()->create();

        $note = $application->brokerNotes()->create([
            'created_by_id' => $user->id,
            'content' => 'Another really important note',
            'public' => true,
        ]);

        getJson(
            uri: route('client.referrals.notes.show', [
                'referral' => Application::factory()->create()->guid,
                'brokerNote' => $note->id,
            ]), headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])->assertNotFound();
    });

    it('allows an authenticated user with the correct scope to view an individual note', function () {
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
                'id' => '8f8e8478-9035-4d23-b9a7-62f4d2612ce4',
                'created_by_id' => $user->id,
                'content' => 'A really important note',
                'public' => true,
            ],
            [
                'id' => '8f8e8478-9035-4d23-b9a7-62f4d2612ce5',
                'created_by_id' => $user->id,
                'content' => 'Another really important note',
                'public' => true,
            ],
        ]);

        getJson(
            uri: route('client.referrals.notes.show', [
                'referral' => $application->guid,
                'brokerNote' => '8f8e8478-9035-4d23-b9a7-62f4d2612ce5',
            ]),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', fn (AssertableJson $json) => $json
                    ->where('id', '8f8e8478-9035-4d23-b9a7-62f4d2612ce5')
                    ->where('application_id', '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98')
                    ->where('created_by', 'test referrer')
                    ->where('created_by_email', 'referrer@nodifi.test')
                    ->where('created_at', '2025-01-01T00:00:00+00:00')
                    ->where('content', 'Another really important note')
                    ->where('subject', ''))
            );
    });

    it('will 403 if a private note', function () {
        Date::setTestNow('2025-01-01 00:00:00');

        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            Scope::SubmitReferral->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'referrer@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        $application = Application::factory()->approved()->create([
            'guid' => '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98',
            'referred_by_id' => $user->id,
        ]);

        $application->brokerNotes()->createMany([
            [
                'id' => '8f8e8478-9035-4d23-b9a7-62f4d2612ce5',
                'created_by_id' => $user->id,
                'content' => 'A really important note',
                'public' => false,
            ],
        ]);

        getJson(
            uri: route('client.referrals.notes.show', [
                'referral' => $application->guid,
                'brokerNote' => '8f8e8478-9035-4d23-b9a7-62f4d2612ce5',
            ]),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )->assertForbidden();
    });

    it('will return the subject if one is set', function () {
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
                'id' => '8f8e8478-9035-4d23-b9a7-62f4d2612ce4',
                'created_by_id' => $user->id,
                'content' => 'A really important note',
                'public' => true,
                'subject' => 'A really important subject',
            ],
            [
                'id' => '8f8e8478-9035-4d23-b9a7-62f4d2612ce5',
                'created_by_id' => $user->id,
                'content' => 'Another really important note',
                'public' => true,
                'subject' => 'A really important subject',
            ],
        ]);

        getJson(
            uri: route('client.referrals.notes.show', [
                'referral' => $application->guid,
                'brokerNote' => '8f8e8478-9035-4d23-b9a7-62f4d2612ce5',
            ]),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', fn (AssertableJson $json) => $json
                    ->where('id', '8f8e8478-9035-4d23-b9a7-62f4d2612ce5')
                    ->where('application_id', '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98')
                    ->where('created_by', 'test referrer')
                    ->where('created_by_email', 'referrer@nodifi.test')
                    ->where('created_at', '2025-01-01T00:00:00+00:00')
                    ->where('content', 'Another really important note')
                    ->where('subject', 'A really important subject'))
            );
    });
});
