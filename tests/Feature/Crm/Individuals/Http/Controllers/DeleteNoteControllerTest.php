<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Application\Note;
use App\Models\Crm\Individual;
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

    $this->individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();
});

it('can delete a note for an individual', function () {
    $note = Note::factory()->create([
        'individual_id' => $this->individual->id,
    ]);

    actingAs($this->user)
        ->deleteJson(route('api.v2.individuals.notes.destroy', [
            'individual' => $this->individual->id,
            'note' => $note->id,
        ]))
        ->assertNoContent();

    expect(Note::find($note->id))->toBeNull();
});

it('cannot delete a note from different individual', function () {
    $otherIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->user->defaultGroup)
        ->create();

    $note = Note::factory()->create([
        'individual_id' => $otherIndividual->id,
    ]);

    actingAs($this->user)
        ->deleteJson(route('api.v2.individuals.notes.destroy', [
            'individual' => $this->individual->id,
            'note' => $note->id,
        ]))
        ->assertNotFound();

    expect(Note::find($note->id))->not->toBeNull();
});

it('cannot delete note for individual not owned by user group', function () {
    $otherBrokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $otherIndividual = Individual::factory()
        ->ownedByBrokerGroup($otherBrokerGroup)
        ->create();

    $note = Note::factory()->create([
        'individual_id' => $otherIndividual->id,
    ]);

    actingAs($this->user)
        ->deleteJson(route('api.v2.individuals.notes.destroy', [
            'individual' => $otherIndividual->id,
            'note' => $note->id,
        ]))
        ->assertForbidden();

    expect(Note::find($note->id))->not->toBeNull();
});
