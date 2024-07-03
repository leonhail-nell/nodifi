<?php

declare(strict_types=1);

namespace Tests\Feature\Lodata;

use App\Models\Application\Application;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('clones an application when a source is specified on creation', function () {
    $this->actingAs($this->resolveActor('admin'));

    $source = Application::factory()->consumerJoint()->owned()->create();
    expect(Application::count())->toBe(1);

    postJson('/odata/Applications', [
        'user_id' => $source->owner_user_id,
        'group_id' => $source->group_id,
        'source_application_id' => $source->id,
    ]);

    expect(Application::count())->toBe(2);
    $clone = Application::whereNot('id', $source->id)->first();

    expect($clone->source_application_id)->toBe($source->id);
    expect($clone->clone)->toBeTruthy();
    expect($clone->owner_user_id)->toBe($source->owner_user_id);
    expect($clone->group_id)->toBe($source->group_id);
    expect($clone->assets->count())->toBe($source->assets->count());
    expect($clone->liabilities->count())->toBe($source->liabilities->count());
    expect($clone->people->count())->toBe($source->people->count());
});
