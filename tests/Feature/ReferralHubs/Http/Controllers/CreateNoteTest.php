<?php

declare(strict_types=1);

use App\Enums\ClientApi\Scope;
use App\Enums\RequestHeader;
use App\Models\Application\Application;
use App\Models\Application\Group;

use App\ReferralHubs\Http\Controllers\CreateReferralNoteController;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(CreateReferralNoteController::class, function () {
    it('authenticates the endpoint', function () {
        $application = Application::factory()->create();

        postJson(route('client.referrals.notes.create', [
            'content' => 'This is a test',
            'referral' => $application->guid,
        ]))->assertUnauthorized();
    });

    it('rejects an authenticated user client token without the correct scope', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: []);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'referrer@nodifi.test',
            'default_group_id' => $group->id,
        ]);

        $application = Application::factory()->create();

        postJson(route('client.referrals.notes.create', [
            'content' => 'This is a test',
            'referral' => $application->guid,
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

        postJson(route('client.referrals.notes.create', [
            'content' => 'This is a test',
            'subject' => 'Your note has a subject',
            'referral' => $application->guid,
        ]),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])->assertForbidden();
    });

    it('allows an authenticated user with the correct scope to create a note', function () {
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

        postJson(route('client.referrals.notes.create', [
            'content' => 'This is a test',
            'subject' => 'Your note has a subject',
            'referral' => $application->guid,
        ]),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])->assertCreated();

        assertDatabaseHas('notes', [
            'created_by_id' => $user->id,
            'application_id' => $application->id,
            'public' => true,
            'content' => 'This is a test',
            'subject' => 'Your note has a subject',
        ]);
    });

    it('allows an authenticated user with the correct scope to create a note including a subject', function () {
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

        postJson(route('client.referrals.notes.create', [
            'content' => 'This is a test',
            'subject' => 'This is a test subject',
            'referral' => $application->guid,
        ]),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])->assertCreated();

        assertDatabaseHas('notes', [
            'created_by_id' => $user->id,
            'application_id' => $application->id,
            'public' => true,
            'content' => 'This is a test',
            'subject' => 'This is a test subject',
        ]);
    });

    it('validates the request and requires both content and subject to be provided', function () {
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

        postJson(route('client.referrals.notes.create', [
            'referral' => $application->guid,
        ]),
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])->assertUnprocessable()
            ->assertValidationFields('content', 'subject');
    });
});
