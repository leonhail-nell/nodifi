<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Webhooks\WebhookSubscription;
use App\Nodifi\Enum\Kinds\FinancialLog as FinancialLogKind;
use App\User;
use App\Webhooks\Jobs\DispatchFinancialLogWebhook;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\URL;
use Mockery\MockInterface;
use Spatie\WebhookServer\CallWebhookJob;
use Tests\Concerns\MocksForrest;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksGuzzle::class,
    MocksForrest::class
);

beforeEach(function () {
    URL::useOrigin(URL::formatScheme().'app.nodifi.testing.localhost/');
});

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

it('sends delayed webhooks for finance logs created', function () {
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
            'owner_user_id' => $hubUser->id,
            'group_id' => $hubGroup->id,
            'referred_by_id' => $referrerUser,
            'referred_to_id' => ReferralHub::factory()->create(),
        ]);

    $this->mockNodifiCrm(function (MockInterface $mock) {
        $mock
            ->shouldReceive('query')
            ->with('SELECT Id from Opportunity WHERE NodifiApplication__c = \'1031150455346032640\'')
            ->andReturn($this->createSuccessfulNodifiCrmQueryResult('Opportunity', '0059200000B4ZbxBAT'));

        $mock
            ->shouldReceive('query')
            ->with('SELECT Id from FinanceLog__x WHERE Id__c = \'1234567891011121314\'')
            ->andReturn($this->createSuccessfulNodifiCrmQueryResult('FinanceLog__x', '0059200000B4ZbxCOW'));
    });

    // Create the webhook for both the create and update events
    WebhookSubscription::factory()->create([
        'signing_key' => 'secret',
        'events' => ['financial_log.created', 'financial_log.updated'],
        'group_id' => $hubGroup->id,
    ]);

    $financialLog = $application->financialLogs()->forceCreate([
        'id' => 1234567891011121314,
        'kind_id' => FinancialLogKind::aggregatorCommission(),
    ]);

    // Now let's modify the financial log and make sure we get an updated webhook
    $financialLog->update([
        'date_paid' => '2025-01-01',
    ]);

    Bus::assertDispatched(DispatchFinancialLogWebhook::class, function (DispatchFinancialLogWebhook $job) {
        return filled($job->delay);
    });
});

it('sends forces the url to append to app tenant if not present', function () {
    Date::setTestNow('2024-01-01 00:00:00');
    Bus::fake();

    Url::forceRootUrl('http://fake.domain.com/');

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

    WebhookSubscription::factory()->create(['events' => ['notes.created'], 'group_id' => $referrerGroup->id]);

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
                'url' => 'http://app.fake.domain.com/api/client/referrals/76a51ea9-bc7a-4350-9895-9bff15719494/notes/'.$noteId,
            ],
        ]));
});

it('leaves the url as current if app tenant already present', function () {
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
                'url' => 'http://app.nodifi.testing.localhost/api/client/referrals/76a51ea9-bc7a-4350-9895-9bff15719494/notes/'.$noteId,
            ],
        ]));
});
