<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\FileNote;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('returns the paginated list of file notes', function (): void {
    /** @var \App\Models\Application\FileNote $fileNote */
    $fileNote = FileNote::factory()->times(2)->create();

    $this
        ->withResourceType('file-notes')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($fileNote)
        ->assertJsonSchema('schemas/file-note.index.json');
});

it('checks the schema format of a single file note', function (): void {
    /** @var \App\Models\Application\FileNote $fileNote */
    $fileNote = FileNote::factory()->create();

    $this
        ->withResourceType('file-notes')
        ->doRead($fileNote->getKey())
        ->assertOk()
        ->assertFetchedOne($fileNote)
        ->assertJsonSchema('schemas/file-note.show.json');
});

it('sets valid sf is published enum Values', function (?int $sfIsPublished): void {
    /** @var \App\Models\Application\FileNote $fileNote */
    $fileNote = FileNote::factory()->create([
        'sf_is_published' => $sfIsPublished,
    ]);

    $this
        ->withResourceType('file-notes')
        ->doRead($fileNote->getKey())
        ->assertOk()
        ->assertFetchedOne($fileNote)
        ->assertJsonSchema('schemas/file-note.show.json');
})->with('sfIsPublishedDataProvider');

dataset('sfIsPublishedDataProvider', function () {
    yield 'Published' => [1];

    yield 'Not published' => [0];

    yield 'Null' => [null];
});
