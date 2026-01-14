<?php

declare(strict_types=1);

use App\Enums\RequestHeader;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Webhooks\WebhookSubscription;
use App\ReferralHubs\Http\Responses\ReferralResponse;
use App\User;
use App\Webhooks\Enums\WebhookEvent;
use Illuminate\Support\Facades\Bus;
use Laravel\Passport\Passport;
use Ramsey\Uuid\Uuid;
use Spatie\WebhookServer\CallWebhookJob;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\deleteJson;
use function Pest\Laravel\postJson;

uses(
    TenantedTestCase::class,
);

it('scopes webhooks to groups and sends the new style payload', function () {
    Date::setTestNow('2024-01-01 00:00:00');

    Bus::fake();

    $hubGroup = Group::factory()->create();
    $referrerGroup = Group::factory()->create();

    /** @var Application $application */
    $application = Application::factory()
        ->create([
            'id' => $id = snowflake_id(),
            'guid' => $guid = Uuid::uuid4()->toString(),
            'group_id' => $hubGroup->id,
            'referred_by_id' => User::factory()->create(['default_group_id' => $referrerGroup->id]),
            'referred_to_id' => $hub = ReferralHub::factory()->create(),
        ]);

    WebhookSubscription::factory()->create([
        'signing_key' => 'secret',
        'events' => [WebhookEvent::ReferralUpdated->value],
        'group_id' => $referrerGroup->id,
    ]);

    $application->update(['status' => 'Approved']);

    Bus::assertDispatched(CallWebhookJob::class, fn ($job) => expect($job->payload)->toMatchArray([
        'resource' => 'referral',
        'type' => 'updated',
        'createdAt' => '2024-01-01T00:00:00+00:00',
        'url' => route('client.referrals.get', $application),
        'data' => ReferralResponse::make($application),
    ]));
});

it('sends webhooks in the old mycrm format when there is no group id linked to the webhook', function () {
    Bus::fake();

    WebhookSubscription::factory()->create([
        'signing_key' => 'secret',
        'events' => ['applications.updated'],
    ]);

    /** @var Application $application */
    $application = Application::factory()->create(['id' => $id = snowflake_id()]);
    $application->update(['status' => 'Approved']);

    Bus::assertDispatched(CallWebhookJob::class, fn ($job) => expect($job->payload)->toMatchArray([
        'action' => 'application.updated',
        'resource' => [
            'id' => $id,
            'type' => 'application',
            'url' => route('api:v1:applications.read', ['record' => $id]),
        ],
    ]));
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
        'events' => ['note.created'],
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

    assertDatabaseHas('webhook_subscriptions', [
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

describe('webhook event filtering', function () {
    it('only dispatches referral.updated webhooks to subscriptions that subscribed to that event', function () {
        // Clean up any lingering webhook subscriptions
        WebhookSubscription::query()->delete();

        Date::setTestNow('2024-01-01 00:00:00');
        Bus::fake();

        $hubGroup = Group::factory()->create();
        $referrerGroup1 = Group::factory()->create();
        $referrerGroup2 = Group::factory()->create();

        /** @var Application $application1 */
        $application1 = Application::factory()
            ->create([
                'group_id' => $hubGroup->id,
                'referred_by_id' => User::factory()->create(['default_group_id' => $referrerGroup1->id]),
                'referred_to_id' => ReferralHub::factory()->create(),
            ]);

        /** @var Application $application2 */
        $application2 = Application::factory()
            ->create([
                'group_id' => $hubGroup->id,
                'referred_by_id' => User::factory()->create(['default_group_id' => $referrerGroup2->id]),
                'referred_to_id' => ReferralHub::factory()->create(),
            ]);

        // Create subscription for referral.updated events
        WebhookSubscription::factory()->create([
            'events' => [WebhookEvent::ReferralUpdated->value],
            'signing_key' => 'secret-referral-updated-test1',
            'group_id' => $referrerGroup1->id,
        ]);

        // Create subscription for note.created events (should NOT receive referral.updated)
        WebhookSubscription::factory()->create([
            'events' => [WebhookEvent::NoteCreated->value],
            'group_id' => $referrerGroup2->id,
        ]);

        // Update the first application to trigger referral.updated webhook
        $application1->update(['status' => 'Approved']);

        // Assert only ONE webhook was dispatched (to the referral.updated subscription)
        Bus::assertDispatchedTimes(CallWebhookJob::class, 1);

        // Assert the webhook was dispatched to the correct subscription
        Bus::assertDispatched(CallWebhookJob::class, function ($job) {
            return $job->webhookUrl === WebhookSubscription::where('signing_key', 'secret-referral-updated-test1')->first()->url;
        });
    });

    it('only dispatches note.created webhooks to subscriptions that subscribed to that event', function () {
        Date::setTestNow('2024-01-01 00:00:00');

        Bus::fake();

        $referrerGroup1 = Group::factory()->create();
        $referrerUser1 = User::factory()
            ->create([
                'first_name' => 'Referral',
                'last_name' => 'Partner 1',
                'email' => 'referral1@partner.com',
                'default_group_id' => $referrerGroup1->id,
            ]);

        $referrerGroup2 = Group::factory()->create();
        $referrerUser2 = User::factory()
            ->create([
                'first_name' => 'Referral',
                'last_name' => 'Partner 2',
                'email' => 'referral2@partner.com',
                'default_group_id' => $referrerGroup2->id,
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
                'id' => 1031150455346032642,
                'guid' => '96a51ea9-bc7a-4350-9895-9bff15719496',
                'group_id' => $hubGroup->id,
                'referred_by_id' => $referrerUser1,
                'referred_to_id' => ReferralHub::factory()->create(),
            ]);

        // Create subscription for note.created events
        WebhookSubscription::factory()->create([
            'signing_key' => 'secret-note-created-test2',
            'events' => [WebhookEvent::NoteCreated->value],
            'group_id' => $referrerGroup1->id,
        ]);

        // Create subscription for referral.updated events (should NOT receive note.created)
        WebhookSubscription::factory()->create([
            'signing_key' => 'secret-referral-updated-test2',
            'events' => [WebhookEvent::ReferralUpdated->value],
            'group_id' => $referrerGroup2->id,
        ]);

        // Create a public note to trigger note.created webhook
        $application->brokerNotes()->create([
            'id' => \Illuminate\Support\Str::orderedUuid()->toString(),
            'created_by_id' => $hubUser->id,
            'public' => true,
            'content' => 'This is a test note.',
        ]);

        // Assert only ONE webhook was dispatched (to the note.created subscription)
        Bus::assertDispatchedTimes(CallWebhookJob::class, 1);

        // Assert the webhook was dispatched to the correct subscription
        Bus::assertDispatched(CallWebhookJob::class, function ($job) {
            return $job->webhookUrl === WebhookSubscription::where('signing_key', 'secret-note-created-test2')->first()->url;
        });
    });

    it('dispatches webhooks to a subscription with multiple events if one matches', function () {
        Date::setTestNow('2024-01-01 00:00:00');
        Bus::fake();

        $hubGroup = Group::factory()->create();
        $referrerGroup = Group::factory()->create();

        /** @var Application $application */
        $application = Application::factory()
            ->create([
                'id' => 1031150455346032643,
                'guid' => 'a6a51ea9-bc7a-4350-9895-9bff15719497',
                'group_id' => $hubGroup->id,
                'referred_by_id' => User::factory()->create(['default_group_id' => $referrerGroup->id]),
                'referred_to_id' => ReferralHub::factory()->create(),
            ]);

        // Create subscription for BOTH referral.updated AND note.created events
        WebhookSubscription::factory()->create([
            'signing_key' => 'secret-multi-event-test4',
            'events' => [
                WebhookEvent::ReferralUpdated->value,
                WebhookEvent::NoteCreated->value,
            ],
            'group_id' => $referrerGroup->id,
        ]);

        // Update the application to trigger referral.updated webhook
        $application->update(['status' => 'Approved']);

        // Assert webhook was dispatched
        Bus::assertDispatchedTimes(CallWebhookJob::class, 1);

        Bus::assertDispatched(CallWebhookJob::class, function ($job) {
            return $job->webhookUrl === WebhookSubscription::where('signing_key', 'secret-multi-event-test4')->first()->url
                && $job->payload['resource'] === 'referral'
                && $job->payload['type'] === 'updated';
        });
    });

    it('does not dispatch webhooks to inactive subscriptions even if they subscribe to the event', function () {
        Date::setTestNow('2024-01-01 00:00:00');
        Bus::fake();

        $hubGroup = Group::factory()->create();
        $referrerGroup = Group::factory()->create();

        /** @var Application $application */
        $application = Application::factory()
            ->create([
                'id' => 1031150455346032644,
                'guid' => 'b6a51ea9-bc7a-4350-9895-9bff15719498',
                'group_id' => $hubGroup->id,
                'referred_by_id' => User::factory()->create(['default_group_id' => $referrerGroup->id]),
                'referred_to_id' => ReferralHub::factory()->create(),
            ]);

        // Create INACTIVE subscription for referral.updated events
        WebhookSubscription::factory()->create([
            'signing_key' => 'secret-inactive-test5',
            'events' => [WebhookEvent::ReferralUpdated->value],
            'group_id' => $referrerGroup->id,
            'active' => false,
        ]);

        // Update the application to trigger referral.updated webhook
        $application->update(['status' => 'Approved']);

        // Assert NO webhooks were dispatched (subscription is inactive)
        Bus::assertNotDispatched(CallWebhookJob::class);
    });
});
