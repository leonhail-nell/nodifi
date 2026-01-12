<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Note;
use App\Models\Crm\Individual;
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

it('can get notes for an organisation', function () {
    $organisationNotes = Note::factory()
        ->count(5)
        ->sequence(fn ($sequence) => [
            'organisation_id' => $this->organisation->id,
            'subject' => 'Note Subject '.($sequence->index + 1),
            'content' => 'Note content for test '.($sequence->index + 1),
            'updated_at' => now()->subMinutes($sequence->index),
        ])
        ->create();

    Note::factory()
        ->state(['application_id' => Application::factory()])
        ->createMany(3);

    Note::factory()
        ->state(['individual_id' => Individual::factory()->ownedByBrokerGroup($this->user->defaultGroup)])
        ->createMany(3);

    Note::factory()
        ->state(['organisation_id' => Organisation::factory()->ownedByBrokerGroup($this->user->defaultGroup)])
        ->createMany(3);

    actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.index', [
            'organisation' => $this->organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveKeys(['data', 'links', 'meta'])
            ->data->toHaveCount(5)
            ->data->{0}->id->toBe((string) $organisationNotes[0]->id)
            ->data->{0}->subject->toBe('Note Subject 1')
            ->data->{0}->content->toBe('Note content for test 1')
            ->data->{0}->createdBy->toBeString()
            ->data->{0}->updatedBy->toBeString()
            ->data->{0}->createdAt->not->toBeNull()
            ->data->{0}->updatedAt->not->toBeNull()
        );
});

it('returns notes ordered by updated_at desc', function () {
    $oldNote = Note::factory()
        ->create([
            'organisation_id' => $this->organisation->id,
            'subject' => 'Old Note',
            'updated_at' => now()->subDays(2),
        ]);

    $newNote = Note::factory()
        ->create([
            'organisation_id' => $this->organisation->id,
            'subject' => 'New Note',
            'updated_at' => now()->subMinutes(5),
        ]);

    $newestNote = Note::factory()
        ->create([
            'organisation_id' => $this->organisation->id,
            'subject' => 'Newest Note',
            'updated_at' => now(),
        ]);

    actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.index', [
            'organisation' => $this->organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(3)
            ->data->{0}->id->toBe((string) $newestNote->id)
            ->data->{1}->id->toBe((string) $newNote->id)
            ->data->{2}->id->toBe((string) $oldNote->id)
        );
});

it('excludes notes from other organisations', function () {
    $organisationNote = Note::factory()
        ->create([
            'organisation_id' => $this->organisation->id,
            'subject' => 'Organisation Note',
        ]);

    $otherOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->user->defaultGroup)
        ->create();

    $otherNote = Note::factory()
        ->create([
            'organisation_id' => $otherOrganisation->id,
            'subject' => 'Other Organisation Note',
        ]);

    actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.index', [
            'organisation' => $this->organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect(collect($response->json('data'))->pluck('id'))
            ->toContain((string) $organisationNote->id)
            ->not->toContain((string) $otherNote->id)
        );
});

it('excludes notes from applications and individuals', function () {
    $organisationNote = Note::factory()
        ->create([
            'organisation_id' => $this->organisation->id,
            'subject' => 'Organisation Note',
        ]);

    $applicationNote = Note::factory()
        ->create([
            'application_id' => Application::factory()->create()->id,
            'subject' => 'Application Note',
        ]);

    $individualNote = Note::factory()
        ->create([
            'individual_id' => Individual::factory()->ownedByBrokerGroup($this->user->defaultGroup)->create()->id,
            'subject' => 'Individual Note',
        ]);

    actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.index', [
            'organisation' => $this->organisation->id,
        ]))
        ->assertOk()
        ->tap(function ($response) use ($organisationNote) {
            expect($response->json())
                ->data->toHaveCount(1)
                ->data->{0}->id->toBe((string) $organisationNote->id);
        });
});

it('handles organisation with no notes', function () {
    actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.index', [
            'organisation' => $this->organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveKeys(['data', 'links', 'meta'])
            ->data->toHaveCount(0)
            ->meta->total->toBe(0)
        );
});

it('paginates results with default page size', function () {
    Note::factory()
        ->count(20)
        ->sequence(fn ($sequence) => [
            'organisation_id' => $this->organisation->id,
            'subject' => 'Note '.($sequence->index + 1),
            'content' => 'Test content '.($sequence->index + 1),
            'updated_at' => now()->subMinutes($sequence->index),
        ])
        ->create();

    actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.index', [
            'organisation' => $this->organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveKeys(['data', 'links', 'meta'])
            ->meta->toHaveKeys(['current_page', 'total', 'per_page', 'last_page'])
            ->meta->total->toBe(20)
            ->meta->current_page->toBe(1)
            ->data->toHaveCount(15)
        );
});

it('can return a second page of results', function () {
    Note::factory()
        ->count(20)
        ->sequence(fn ($sequence) => [
            'organisation_id' => $this->organisation->id,
            'subject' => sprintf('Note %02d', $sequence->index + 1),
            'content' => 'Test content '.($sequence->index + 1),
            'updated_at' => now()->subMinutes($sequence->index),
        ])
        ->create();

    $firstPageResponse = actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.index', [
            'organisation' => $this->organisation->id,
            'page' => 1,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->meta->current_page->toBe(1)
            ->meta->total->toBe(20)
            ->meta->last_page->toBe(2)
            ->data->toHaveCount(15)
        );

    $secondPageResponse = actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.index', [
            'organisation' => $this->organisation->id,
            'page' => 2,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->meta->current_page->toBe(2)
            ->meta->total->toBe(20)
            ->meta->last_page->toBe(2)
            ->data->toHaveCount(5)
        );

    $firstPageIds = collect($firstPageResponse->json('data'))->pluck('id');
    $secondPageIds = collect($secondPageResponse->json('data'))->pluck('id');

    expect($firstPageIds->intersect($secondPageIds))->toBeEmpty();
});

it('respects custom per_page parameter', function () {
    Note::factory()
        ->count(10)
        ->create([
            'organisation_id' => $this->organisation->id,
            'content' => 'Test content',
        ]);

    actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.index', [
            'organisation' => $this->organisation->id,
            'per_page' => 5,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->meta->per_page->toBe(5)
            ->meta->total->toBe(10)
            ->meta->last_page->toBe(2)
            ->data->toHaveCount(5)
        );
});

it('includes complete note data structure', function () {
    test()->travelTo('2025-11-11');

    $note = Note::factory()
        ->create([
            'organisation_id' => $this->organisation->id,
            'subject' => 'Test Subject',
            'content' => 'Test content for the note',
        ]);

    actingAs($this->user)
        ->getJson(route('api.v2.organisations.notes.index', [
            'organisation' => $this->organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->toMatchArray([
                'id' => (string) $note->id,
                'subject' => 'Test Subject',
                'content' => 'Test content for the note',
                'createdBy' => $note->createdBy->name,
                'updatedBy' => $note->updatedBy?->name ?: '',
                'createdAt' => '2025-11-11 00:00:00+00:00',
                'updatedAt' => '2025-11-11 00:00:00+00:00',
            ])
        );
});
