<?php

declare(strict_types=1);

use App\DocumentCollection\Notifications\DocumentsReceived;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;
use Illuminate\Http\Response;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Notification;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('sends a notification', function () {
    Notification::fake();

    $request = DocumentCollectionRequest::factory()
        ->withApplication(Application::factory()->owned()->create())
        ->create();

    postJson(route('api.v2.document-collection.finish', [
        'hashId' => $request->hashed_id,
    ]))->assertNoContent();

    Notification::assertSentTo($request->application->owner, function (DocumentsReceived $notification) use ($request) {
        return $notification instanceof DocumentsReceived && $notification->request->id === $request->id;
    });
});

it('throws an error when exceeds request limit', function () {
    Notification::fake();
    config(['app.requests_per_minute' => 5]);
    $this->withMiddleware([
        ThrottleRequests::class,
    ]);

    $request = DocumentCollectionRequest::factory()
        ->withApplication(Application::factory()->owned()->create())
        ->create();

    for ($i = 1; $i <= 5; $i++) {
        $response = postJson(route('api.v2.document-collection.finish', [
            'hashId' => $request->hashed_id,
        ]))->assertNoContent();

        $response->assertHeader('X-RateLimit-Remaining', 5 - $i);
    }

    postJson(route('api.v2.document-collection.finish', [
        'hashId' => $request->hashed_id,
    ]))->assertStatus(Response::HTTP_TOO_MANY_REQUESTS);
});

it('allows sending multiple requests exceeding the rate limit with different hash IDs', function () {
    Notification::fake();
    config(['app.requests_per_minute' => 2]);
    $this->withMiddleware([
        ThrottleRequests::class,
    ]);

    for ($i = 1; $i <= 3; $i++) {
        $request = DocumentCollectionRequest::factory()
            ->withApplication(Application::factory()->owned()->create())
            ->create();

        postJson(route('api.v2.document-collection.finish', [
            'hashId' => $request->hashed_id,
        ]))->assertNoContent();
    }
});
