<?php

declare(strict_types=1);

use App\Events\Application\UpdatedWebhook;
use App\Models\Application\Application;
use App\Models\Application\Event as EventModel;
use App\Models\Webhooks\WebhookNotification;
use App\Models\Webhooks\WebhookSubscription;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksGuzzle::class,
);

it('sends and stores a webhook on application updated', function () {
    $this->mockGuzzle([
        new Response(),
    ]);

    /** @var Application $application */
    $application = Application::factory()->consumerIndividual()->create([]);

    /** @var WebhookSubscription $subscription */
    WebhookSubscription::create([
        'user_id' => 1,
        'url' => 'http://someurl.for.webhooks/send',
        'signing_key' => Str::random(32),
        'active' => 1,
    ])->events()->attach(EventModel::whereName('applications.updated')->first());

    event(new UpdatedWebhook($application));

    $this->assertDatabaseCount(WebhookNotification::class, 1);
});

it('triggers updated when an application is updated', function () {
    $this->mockGuzzle([
        new Response(),
    ]);

    Event::fake();

    /** @var Application $application */
    $application = Application::factory()->consumerIndividual()->create([]);

    $application->source_external_reference = 'Updated Loan Reason';
    $application->save();

    Event::assertDispatched(UpdatedWebhook::class);
});
