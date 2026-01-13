<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Note;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->user = User::factory()
        ->newcrm()
        ->create();

    $this->user->groups()->attach($brokerGroup);
    $this->user->defaultGroup()->associate($brokerGroup);
    $this->user->save();

    $this->application = Application::factory()
        ->for($brokerGroup, 'group')
        ->for($this->user, 'owner')
        ->create();
});

it('can delete a note for a deal', function () {
    $note = Note::factory()->create([
        'application_id' => $this->application->id,
    ]);

    actingAs($this->user)
        ->deleteJson(route('api.v2.deals.notes.destroy', [
            'application' => $this->application->guid,
            'brokerNote' => $note->id,
        ]))
        ->assertNoContent();

    expect(Note::find($note->id))->toBeNull();
});

it('cannot delete a note from different application', function () {
    $otherApplication = Application::factory()
        ->for($this->user->defaultGroup, 'group')
        ->create();

    $note = Note::factory()->create([
        'application_id' => $otherApplication->id,
    ]);

    actingAs($this->user)
        ->deleteJson(route('api.v2.deals.notes.destroy', [
            'application' => $this->application->guid,
            'brokerNote' => $note->id,
        ]))
        ->assertNotFound();

    expect(Note::find($note->id))->not->toBeNull();
});

it('can delete note for application owned by different group when user has crm access', function () {
    $otherBrokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $otherApplication = Application::factory()
        ->for($otherBrokerGroup, 'group')
        ->create();

    $note = Note::factory()->create([
        'application_id' => $otherApplication->id,
    ]);

    actingAs($this->user)
        ->deleteJson(route('api.v2.deals.notes.destroy', [
            'application' => $otherApplication->guid,
            'brokerNote' => $note->id,
        ]))
        ->assertNoContent();

    expect(Note::find($note->id))->toBeNull();
});
