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
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->user = User::factory()
        ->newcrm()
        ->create();

    $this->user->groups()->attach($this->brokerGroup);
    $this->user->defaultGroup()->associate($this->brokerGroup);
    $this->user->save();

    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();
});

it('can get a specific note for an organisation', function () {
    $createdBy = User::factory()->newcrm()->create();
    $updatedBy = User::factory()->newcrm()->create();

    $note = Note::factory()
        ->forOrganisation($this->organisation)
        ->create([
            'subject' => 'Test Note Subject',
            'content' => 'Test note content here',
            'created_by_id' => $createdBy->id,
            'updated_by_id' => $updatedBy->id,
        ]);

    actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.show', [
            'organisation' => $this->organisation->id,
            'note' => $note->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->id->toBe($note->id)
            ->subject->toBe('Test Note Subject')
            ->content->toBe('Test note content here')
            ->createdBy->toBe($createdBy->name)
            ->updatedBy->toBe($updatedBy->name)
            ->createdAt->not->toBeNull()
            ->updatedAt->not->toBeNull()
        );
});

it('returns note with empty strings when subject and content are empty', function () {
    $createdBy = User::factory()->newcrm()->create();

    $note = Note::factory()
        ->forOrganisation($this->organisation)
        ->create([
            'subject' => null,
            'content' => null,
            'created_by_id' => $createdBy->id,
            'updated_by_id' => null,
        ]);

    actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.show', [
            'organisation' => $this->organisation->id,
            'note' => $note->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->id->toBe($note->id)
            ->subject->toBe('')
            ->content->toBe('')
            ->createdBy->toBe($createdBy->name)
            ->updatedBy->toBe('')
            ->createdAt->not->toBeNull()
            ->updatedAt->not->toBeNull()
        );
});

it('returns user name for created by when user exists', function () {
    $createdBy = User::factory()->newcrm()->create();

    $note = Note::factory()
        ->forOrganisation($this->organisation)
        ->create([
            'subject' => 'Test Subject',
            'content' => 'Test content',
            'created_by_id' => $createdBy->id,
            'updated_by_id' => null,
        ]);

    actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.show', [
            'organisation' => $this->organisation->id,
            'note' => $note->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->createdBy->toBe($createdBy->name)
            ->updatedBy->toBe('')
        );
});

it('returns 404 when note does not exist', function () {
    $nonExistentNoteId = '99999999-9999-9999-9999-999999999999';

    actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.show', [
            'organisation' => $this->organisation->id,
            'note' => $nonExistentNoteId,
        ]))
        ->assertNotFound();
});

it('returns 404 when organisation does not exist', function () {
    $note = Note::factory()
        ->forOrganisation($this->organisation)
        ->create([
            'updated_by_id' => User::factory(),
        ]);

    $nonExistentOrganisationId = 99999;

    actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.show', [
            'organisation' => $nonExistentOrganisationId,
            'note' => $note->id,
        ]))
        ->assertNotFound();
});

it('returns 404 when note belongs to different organisation', function () {
    $otherOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $note = Note::factory()
        ->forOrganisation($otherOrganisation)
        ->create([
            'updated_by_id' => User::factory(),
        ]);

    actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.show', [
            'organisation' => $this->organisation->id,
            'note' => $note->id,
        ]))
        ->assertNotFound();
});

it('returns timestamps for note', function () {
    test()->travelTo('2025-11-11');

    $createdBy = User::factory()->newcrm()->create();

    $note = Note::factory()
        ->forOrganisation($this->organisation)
        ->create([
            'subject' => 'Timestamped Note',
            'content' => 'This note has timestamps',
            'created_by_id' => $createdBy->id,
            'updated_by_id' => $createdBy->id,
        ]);

    actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.show', [
            'organisation' => $this->organisation->id,
            'note' => $note->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->createdAt->not->toBeNull()
            ->updatedAt->not->toBeNull()
            ->createdAt->toBe('2025-11-11 00:00:00+00:00')
            ->updatedAt->toBe('2025-11-11 00:00:00+00:00')
        );
});
