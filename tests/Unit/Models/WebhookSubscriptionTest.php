<?php

declare(strict_types=1);

use App\Models\Webhooks\WebhookSubscription;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksGuzzle::class,
);

it('can be queried by event name', function () {
    WebhookSubscription::factory()->create(['events' => ['applications.saved']]);

    expect(WebhookSubscription::forEvent('applications.saved')->count())->toBe(1);
});
