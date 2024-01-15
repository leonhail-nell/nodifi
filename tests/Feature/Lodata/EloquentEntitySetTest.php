<?php

declare(strict_types=1);

namespace Tests\Feature\Lodata;

use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('authenticates creating a fam model', function () {
    $this->actingAs($this->resolveActor('admin'));

    $application = Application::factory()->create();

    $this->postJson('/odata/Leads', [
        'application_id' => $application->id,
        'person_1_first_name' => 'Sam',
        'form' => 'Tick n Flick',
    ])->assertCreated();
});

it('authenticates creating a non-fam model', function () {
    $user = $this->resolveActor('user');

    $this->actingAs($user);

    $this->postJson('/odata/Applications', [
        'user_id' => $user->id,
        'group_id' => $user->groups->first()->id,
    ])->assertCreated();
});

it('forbids creating a fam model', function () {
    $this->actingAs($this->resolveActor('user'));

    $application = Application::factory()->create();

    $this->postJson('/odata/Leads', [
        'application_id' => $application->id,
        'person_1_first_name' => 'Sam',
        'form' => 'Tick n Flick',
    ])->assertForbidden();
});

it('forbids creating a non-fam model', function () {
    $user = $this->resolveActor('user');

    $this->actingAs($user);

    $this->postJson('/odata/Applications', [
        'user_id' => $this->resolveActor('admin')->id,
        'group_id' => $user->groups->first()->id,
    ])->assertForbidden();
});

it('autheticates creating a fam model for basic user', function () {
    $user = $this->resolveActor('user');

    $this->actingAs($user);

    $application = Application::factory()->create([
        'owner_user_id' => $user->id,
    ]);

    $this->postJson('/odata/Leads', [
        'application_id' => $application->id,
        'person_1_first_name' => 'Sam',
        'form' => 'Tick n Flick',
    ])->assertCreated();
});
