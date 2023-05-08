<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\FileNote;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class FileNoteTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_file_notes(): void
    {
        /** @var \App\Models\Application\FileNote $fileNote */
        $fileNote = FileNote::factory()->times(2)->create();

        $this
            ->withResourceType('file-notes')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($fileNote)
            ->assertJsonSchema('schemas/file-note.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_file_note(): void
    {
        /** @var \App\Models\Application\FileNote $fileNote */
        $fileNote = FileNote::factory()->create();

        $this
            ->withResourceType('file-notes')
            ->doRead($fileNote->getKey())
            ->assertOk()
            ->assertFetchedOne($fileNote)
            ->assertJsonSchema('schemas/file-note.show.json');
    }

    /**
     * @test
     *
     * @dataProvider sfIsPublisedDataProvider
     */
    public function it_sets_valid_sf_is_published_enum_Values(?int $sfIsPublished): void
    {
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
    }

    public function sfIsPublisedDataProvider(): iterable
    {
        yield 'Published' => [1];
        yield 'Not published' => [0];
        yield 'Null' => [null];
    }
}
