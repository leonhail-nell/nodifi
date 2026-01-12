<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Application\Note;
use App\Models\Crm\Organisation;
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

    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();
});

it('can delete a note for an organisation', function () {
    $note = Note::factory()->create([
        'organisation_id' => $this->organisation->id,
    ]);

    actingAs($this->user)
        ->deleteJson(route('api.v2.organisations.notes.destroy', [
            'organisation' => $this->organisation->id,
            'note' => $note->id,
        ]))
        ->assertNoContent();

    expect(Note::find($note->id))->toBeNull();
});

it('cannot delete a note from different organisation', function () {
    $otherOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->user->defaultGroup)
        ->create();

    $note = Note::factory()->create([
        'organisation_id' => $otherOrganisation->id,
    ]);

    actingAs($this->user)
        ->deleteJson(route('api.v2.organisations.notes.destroy', [
            'organisation' => $this->organisation->id,
            'note' => $note->id,
        ]))
        ->assertNotFound();

    expect(Note::find($note->id))->not->toBeNull();
});

it('cannot delete note for organisation not owned by user group', function () {
    $otherBrokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $otherOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($otherBrokerGroup)
        ->create();

    $note = Note::factory()->create([
        'organisation_id' => $otherOrganisation->id,
    ]);

    actingAs($this->user)
        ->deleteJson(route('api.v2.organisations.notes.destroy', [
            'organisation' => $otherOrganisation->id,
            'note' => $note->id,
        ]))
        ->assertForbidden();

    expect(Note::find($note->id))->not->toBeNull();
});
