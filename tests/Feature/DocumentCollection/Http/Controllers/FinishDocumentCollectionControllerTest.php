<?php

declare(strict_types=1);

use App\DocumentCollection\Notifications\DocumentsReceived;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;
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
