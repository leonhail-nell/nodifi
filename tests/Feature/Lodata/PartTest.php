<?php

declare(strict_types=1);

namespace Tests\Feature\Lodata;

use App\Data\PartMetaData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;

uses(TenantedTestCase::class);

it('can create part external object', function () {
    $app = Application::factory()->create();

    $part = Part::make([
        'kind_id' => Kinds\Part::applicant()->value,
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
    expect(Part::make([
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

it('can create a part', function () {
    $application = Application::factory()->owned($user = $this->resolveActor('user'))->create();
    $person = $application->people()->save(Person::factory()->make());
    $business = $application->businesses()->save(Business::factory()->make());

    $this
        ->actingAs($user)
        ->postJson('/odata/Parts', [
            'application_id' => $application->id,
            'kind_id' => Kinds\Part::director(),
            'parent_partable_id' => $business->id,
            'parent_partable_type' => 'businesses',
            'child_partable_id' => $person->id,
            'child_partable_type' => 'people',
        ])
        ->assertCreated();

    assertDatabaseHas(Part::class, [
        'application_id' => $application->id,
        'kind_id' => Kinds\Part::director()->value,
        'parent_partable_id' => $business->id,
        'parent_partable_type' => 'businesses',
        'child_partable_id' => $person->id,
        'child_partable_type' => 'people',
    ]);
});

it('can create a part with metadata', function () {
    $application = Application::factory()->owned($user = $this->resolveActor('user'))->create();
    $person = $application->people()->save(Person::factory()->make());
    $business = $application->businesses()->save(Business::factory()->make());

    $this
        ->actingAs($user)
        ->postJson('/odata/Parts', [
            'application_id' => $application->id,
            'kind_id' => Kinds\Part::director(),
            'parent_partable_id' => $business->id,
            'parent_partable_type' => 'businesses',
            'child_partable_id' => $person->id,
            'child_partable_type' => 'people',
            'metadata_purpose' => 'This is my purpose',
            'metadata_consolidatedGroupName' => 'Starks Industry Pty Ltd',
        ])
        ->assertCreated();

    assertDatabaseHas(Part::class, [
        'application_id' => $application->id,
        'kind_id' => Kinds\Part::director()->value,
        'parent_partable_id' => $business->id,
        'parent_partable_type' => 'businesses',
        'child_partable_id' => $person->id,
        'child_partable_type' => 'people',
        'metadata->purpose' => 'This is my purpose',
        'metadata->consolidatedGroupName' => 'Starks Industry Pty Ltd',
    ]);
});

it('can get part with metadata', function () {
    $application = Application::factory()->owned($user = $this->resolveActor('user'))->create();
    $person = $application->people()->save(Person::factory()->make());
    $business = $application->businesses()->save(Business::factory()->make());

    $this
        ->actingAs($user)
        ->postJson('/odata/Parts', [
            'application_id' => $application->id,
            'kind_id' => Kinds\Part::director(),
            'parent_partable_id' => $business->id,
            'parent_partable_type' => 'businesses',
            'child_partable_id' => $person->id,
            'child_partable_type' => 'people',
            'metadata_purpose' => 'This is my purpose',
            'metadata_consolidatedGroupName' => 'Starks Industry Pty Ltd',
        ])
        ->assertCreated();

    $response = $this
        ->actingAs($user)
        ->getJson("/odata/Parts/{$application->parts->first()->id}")
        ->assertOk();

    expect($response->getResource()->getSource()->metadata)
        ->toBeInstanceOf(PartMetaData::class)
        ->purpose->toBe('This is my purpose')
        ->consolidatedGroupName->toBe('Starks Industry Pty Ltd');
});
