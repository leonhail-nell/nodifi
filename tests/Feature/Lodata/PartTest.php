<?php

declare(strict_types=1);

namespace Tests\Feature\Lodata;

use App\Lodata\Models\Part as OdataPart;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can create part external object', function () {
    $app = Application::factory()->create();

    $part = OdataPart::make([
        'kind_id' => PartKind::applicant()->value,
        'parent_partable_id' => '123',
        'parent_partable_type' => 'loan',
        'child_partable_id' => '213',
        'child_partable_type' => 'people',
        'priority' => '1',
    ])->application()->associate($app->id);
    $part->save();

    expect($app->refresh())
        ->parts->toHaveCount(1);
});

it('can update', function () {
    expect(OdataPart::make([
        'priority' => '1',
    ]))->priority->toBe(1);
});

it('can create parts as external object using POST method', function () {
    $this->actingAs($this->resolveActor('admin'));

    $app = Application::factory()->create();

    $this->postJson('/odata/Parts', [
        'application_id' => $app->id,
        'parent_partable_id' => '123',
        'parent_partable_type' => 'loan',
        'child_partable_id' => '213',
        'child_partable_type' => 'people',
        'priority' => '1',
    ])->assertCreated();
});

it('can update parts as external object using PATCH method', function () {
    $this->actingAs($this->resolveActor('admin'));

    $app = Application::factory()->create();

    $this->postJson('/odata/Parts', [
        'application_id' => $app->id,
        'parent_partable_id' => '123',
        'parent_partable_type' => 'loan',
        'child_partable_id' => '213',
        'child_partable_type' => 'people',
        'priority' => '0',
    ])->assertCreated();

    $this->patchJson("/odata/Parts/{$app->parts->first()->id}", [
        'priority' => 1,
    ])->assertOk();

    expect($app->refresh())
        ->parts->toHaveCount(1)
        ->parts->first()->priority->toBe(1);
});
