<?php

declare(strict_types=1);

namespace Tests\Feature\Lodata;

use App\Models\Application\Application;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;

uses(TenantedTestCase::class);

it('can create a note', function () {
    $this->actingAs($this->resolveActor('admin'));

    $application = Application::factory()->owned()->create();

    $this->postJson('/odata/Notes', [
        'application_id' => $application->id,
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'content' => 'OData is cool!',
    ])->assertCreated();

    assertDatabaseHas('notes', [
        'application_id' => $application->id,
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'content' => 'OData is cool!',
    ]);
});

it('can create a note with super cool emojis', function () {
    $this->actingAs($this->resolveActor('admin'));

    $application = Application::factory()->owned()->create();

    $this->postJson('/odata/Notes', [
        'application_id' => $application->id,
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'content' => '😊 😀 OData 😁 is 😅 cool! 😊 But 😜 not 😟 really 😡',
    ])->assertCreated();

    assertDatabaseHas('notes', [
        'application_id' => $application->id,
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'content' => '  OData  is  cool!  But  not  really ',
    ]);
});

it('can will handle subject set in lodata too', function () {
    $this->actingAs($this->resolveActor('admin'));

    $application = Application::factory()->owned()->create();

    $this->postJson('/odata/Notes', [
        'application_id' => $application->id,
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'content' => 'OData is cool!',
        'subject' => 'This is a test subject',
    ])->assertCreated();

    assertDatabaseHas('notes', [
        'application_id' => $application->id,
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'content' => 'OData is cool!',
        'subject' => 'This is a test subject',
    ]);
});
