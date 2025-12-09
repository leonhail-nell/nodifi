<?php

declare(strict_types=1);

use App\Enums\RequestHeader;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Webhooks\WebhookSubscription;
use App\User;
use App\Webhooks\Enums\WebhookEvent;
use Illuminate\Support\Facades\Bus;
use Laravel\Passport\Passport;
use Spatie\WebhookServer\CallWebhookJob;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;
use function Pest\Laravel\postJson;

uses(
    TenantedTestCase::class,
);

it('sends webhooks in the old mycrm format when there is no group id linked to the webhook', function () {
    Bus::fake();

    WebhookSubscription::factory()->create([
        'signing_key' => 'secret',
        'events' => ['applications.updated'],
    ]);

    /** @var Application $application */
    $application = Application::factory()->create(['id' => 1031150455346032640]);
    $application->update(['status' => 'Approved']);

    Bus::assertDispatched(CallWebhookJob::class, fn ($job) => expect($job->payload)->toMatchArray([
        'action' => 'application.updated',
        'resource' => [
            'id' => '1031150455346032640',
            'type' => 'application',
            'url' => route('api:v1:applications.read', ['record' => '1031150455346032640']),
        ],
    ]));
});

it('scopes webhooks to groups and sends the new style payload', function () {
    Date::setTestNow('2024-01-01 00:00:00');

    Bus::fake();

    $hubGroup = Group::factory()->create();
    $referrerGroup = Group::factory()->create();

    /** @var Application $application */
    $application = Application::factory()
        ->create([
            'id' => 1031150455346032640,
            'guid' => '76a51ea9-bc7a-4350-9895-9bff15719494',
            'group_id' => $hubGroup->id,
            'referred_by_id' => User::factory()->create(['default_group_id' => $referrerGroup->id]),
            'referred_to_id' => ReferralHub::factory()->create(),
        ]);

    WebhookSubscription::factory()->create([
        'signing_key' => 'secret',
        'events' => ['applications.updated'],
        'group_id' => $referrerGroup->id,
    ]);

    $application->update(['status' => 'Approved']);

    Bus::assertDispatched(CallWebhookJob::class, fn ($job) => expect($job->payload)
        ->id->toBeUuid()
        ->and($job->payload)
        ->toMatchArray([
            'resource' => 'referral',
            'type' => 'updated',
            'created_at' => '2024-01-01T00:00:00+00:00',
            'data' => [
                'id' => '76a51ea9-bc7a-4350-9895-9bff15719494',
                'url' => route('client.referrals.get', ['referral' => '76a51ea9-bc7a-4350-9895-9bff15719494']),
            ],
        ]));
});

it('sends webhooks for notes created', function () {
    Date::setTestNow('2024-01-01 00:00:00');

    Bus::fake();

    $referrerGroup = Group::factory()->create();
    $referrerUser = User::factory()
        ->create([
            'first_name' => 'Referral',
            'last_name' => 'Partner',
            'email' => 'referral@partner.com',
            'default_group_id' => $referrerGroup->id,
        ]);

    $hubGroup = Group::factory()->create();
    $hubUser = User::factory()
        ->create([
            'first_name' => 'Hub',
            'last_name' => 'Worker',
            'email' => 'worker@hub.com',
            'default_group_id' => $hubGroup->id,
        ]);

    /** @var Application $application */
    $application = Application::factory()
        ->create([
            'id' => 1031150455346032640,
            'guid' => '76a51ea9-bc7a-4350-9895-9bff15719494',
            'group_id' => $hubGroup->id,
            'referred_by_id' => $referrerUser,
            'referred_to_id' => ReferralHub::factory()->create(),
        ]);

    WebhookSubscription::factory()->create([
        'signing_key' => 'secret',
        'events' => ['notes.created'],
        'group_id' => $referrerGroup->id,
    ]);

    $application->brokerNotes()->create([
        'id' => $noteId = \Illuminate\Support\Str::orderedUuid()->toString(),
        'created_by_id' => $hubUser->id,
        'public' => true,
        'content' => 'This is a test of the computers navigational systems.',
    ]);

    Bus::assertDispatched(CallWebhookJob::class, fn ($job) => expect($job->payload)
        ->id->toBeUuid()
        ->and($job->payload)
        ->toMatchArray([
            'resource' => 'note',
            'type' => 'created',
            'created_at' => '2024-01-01T00:00:00+00:00',
            'data' => [
                'id' => $noteId,
                'referral_id' => '76a51ea9-bc7a-4350-9895-9bff15719494',
                'url' => route('client.referrals.notes.show', ['referral' => '76a51ea9-bc7a-4350-9895-9bff15719494', 'brokerNote' => $noteId]),
            ],
        ]));
});

it('does not send webhooks if this a private note', function () {
    Bus::fake();

    $referrerGroup = Group::factory()->create();
    $referrerUser = User::factory()
        ->create([
            'first_name' => 'Referral',
            'last_name' => 'Partner',
            'email' => 'referral@partner.com',
            'default_group_id' => $referrerGroup->id,
        ]);

    $hubGroup = Group::factory()->create();
    $hubUser = User::factory()
        ->create([
            'first_name' => 'Hub',
            'last_name' => 'Worker',
            'email' => 'worker@hub.com',
            'default_group_id' => $hubGroup->id,
        ]);

    /** @var Application $application */
    $application = Application::factory()
        ->create([
            'id' => 1031150455346032640,
            'guid' => '76a51ea9-bc7a-4350-9895-9bff15719494',
            'group_id' => $hubGroup->id,
            'referred_by_id' => $referrerUser,
            'referred_to_id' => ReferralHub::factory()->create(),
        ]);

    WebhookSubscription::factory()->create([
        'signing_key' => 'secret',
        'events' => ['notes.created'],
        'group_id' => $referrerGroup->id,
    ]);

    $application->brokerNotes()->create([
        'created_by_id' => $hubUser->id,
        'public' => false,
        'content' => 'This is a test of the computers navigational systems.',
    ]);

    Bus::assertNotDispatched(CallWebhookJob::class);
});

it('does not send webhooks if this not a referral', function () {
    Bus::fake();

    $referrerGroup = Group::factory()->create();

    $hubUser = User::factory()
        ->create([
            'first_name' => 'Hub',
            'last_name' => 'Worker',
            'email' => 'worker@hub.com',
        ]);

    /** @var Application $application */
    $application = Application::factory()
        ->create([
            'id' => 1031150455346032640,
            'guid' => '76a51ea9-bc7a-4350-9895-9bff15719494',
            'group_id' => $referrerGroup->id,
        ]);

    WebhookSubscription::factory()->create([
        'signing_key' => 'secret',
        'events' => ['notes.created'],
        'group_id' => $referrerGroup->id,
    ]);

    $application->brokerNotes()->create([
        'created_by_id' => $hubUser->id,
        'public' => true,
        'content' => 'This is a test of the computers navigational systems.',
    ]);

    Bus::assertNotDispatched(CallWebhookJob::class);
});

it('does not send webhooks to mycrm if the default group is null', function () {
    Bus::fake();

    // This user does not have a `default_group_id`
    $referrerUser = User::factory()
        ->create([
            'first_name' => 'Referral',
            'last_name' => 'Partner',
            'email' => 'referral@partner.com',
            'default_group_id' => null,
        ]);

    $hubGroup = Group::factory()->create();
    $hubUser = User::factory()
        ->create([
            'first_name' => 'Hub',
            'last_name' => 'Worker',
            'email' => 'worker@hub.com',
            'default_group_id' => $hubGroup->id,
        ]);

    /** @var Application $application */
    $application = Application::factory()
        ->create([
            'id' => 1031150455346032640,
            'guid' => '76a51ea9-bc7a-4350-9895-9bff15719494',
            'group_id' => $hubGroup->id,
            'referred_by_id' => $referrerUser,
            'referred_to_id' => ReferralHub::factory()->create(),
        ]);

    // Create a webhook with a `null` `group_id` to emulate MyCRM webhooks
    WebhookSubscription::factory()->create([
        'signing_key' => 'secret',
        'events' => ['notes.created'],
        'group_id' => null,
    ]);

    $application->brokerNotes()->create([
        'created_by_id' => $hubUser->id,
        'public' => false,
        'content' => 'This is a test of the computers navigational systems.',
    ]);

    Bus::assertNotDispatched(CallWebhookJob::class);
});

it('a user can self register a webhook', function () {
    $client = test()->createClient();

    Passport::actingAsClient(client: $client, scopes: []);

    $group = Group::factory()->hasAttached($client)->create();

    $user = User::factory()->active()->hasAttached($group)->create([
        'email' => 'webhook@nodifi.test',
    ]);

    postJson(
        uri: route('webhooks.create'),
        data: [
            'url' => 'https://www.example.com/webhook',
            'signing_key' => 'thisissecret',
            'events' => [
                WebhookEvent::ReferralUpdated->value,
            ],
        ],
        headers: [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])->assertCreated();

    $this->assertDatabaseHas('webhook_subscriptions', [
        'url' => 'https://www.example.com/webhook',
        'signing_key' => 'thisissecret',
    ]);
});

it('a user can deregister a webhook', function () {
    $client = test()->createClient();

    Passport::actingAsClient(client: $client, scopes: []);

    $group = Group::factory()->hasAttached($client)->create();

    $user = User::factory()->active()->hasAttached($group)->create([
        'email' => 'webhook@nodifi.test',
    ]);

    $subscription = WebhookSubscription::factory()->create([
        'user_id' => $user->id,
        'group_id' => $group->id,
    ]);

    expect($subscription->deleted_at)->toBeNull();

    deleteJson(
        uri: route('webhooks.delete', $subscription->id),
        headers: [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])->assertNoContent();
});
