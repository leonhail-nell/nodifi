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

it('can update a note for an organisation', function () {
    $note = Note::factory()
        ->forOrganisation($this->organisation)
        ->create([
            'content' => 'Original Content',
            'subject' => 'Original Subject',
            'created_by_id' => $this->user->id,
        ]);

    actingAs($this->user)
        ->patchJson(route('api.v2.organisations.notes.update', [
            'organisation' => $this->organisation->id,
            'note' => $note->id,
        ]), [
            'subject' => 'Updated Subject',
            'content' => 'Updated Content',
        ])
        ->assertNoContent();

    expect($note->refresh())
        ->content->toBe('Updated Content')
        ->subject->toBe('Updated Subject')
        ->updatedBy->id->toBe((string) $this->user->id)
        ->createdBy->id->toBe((string) $this->user->id)
        ->public->toBeFalse();
});

it('validates required fields when updating a note', function () {
    $note = Note::factory()
        ->forOrganisation($this->organisation)
        ->create([
        ]);

    actingAs($this->user)
        ->patchJson(route('api.v2.organisations.notes.update', [
            'organisation' => $this->organisation->id,
            'note' => $note->id,
        ]))
        ->assertStatus(422)
        ->assertJsonValidationErrors([
            'subject',
            'content',
        ]);
});

it('validates subject max length when updating a note', function () {
    $note = Note::factory()
        ->forOrganisation($this->organisation)
        ->create([
        ]);

    actingAs($this->user)
        ->patchJson(route('api.v2.organisations.notes.update', [
            'organisation' => $this->organisation->id,
            'note' => $note->id,
        ]), [
            'subject' => str_repeat('a', 256),
            'content' => 'Updated Content',
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors([
            'subject',
        ]);
});

it('validates subject data type', function () {
    $note = Note::factory()
        ->forOrganisation($this->organisation)
        ->create([
        ]);

    actingAs($this->user)
        ->patchJson(route('api.v2.organisations.notes.update', [
            'organisation' => $this->organisation->id,
            'note' => $note->id,
        ]), [
            'subject' => 123,
            'content' => 'Updated Content',
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors([
            'subject',
        ]);
});

it('validates content data type', function () {
    $note = Note::factory()
        ->forOrganisation($this->organisation)
        ->create([
        ]);

    actingAs($this->user)
        ->patchJson(route('api.v2.organisations.notes.update', [
            'organisation' => $this->organisation->id,
            'note' => $note->id,
        ]), [
            'subject' => 'Valid Subject',
            'content' => ['invalid' => 'array'],
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors([
            'content',
        ]);
});

it('cannot update a note belonging to different organisation', function () {
    $otherGroup = Group::factory()->newcrm()->create();
    $otherOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($otherGroup)
        ->create();

    $note = Note::factory()
        ->forOrganisation($otherOrganisation)
        ->create();

    actingAs($this->user)
        ->patchJson(route('api.v2.organisations.notes.update', [
            'organisation' => $this->organisation->id,
            'note' => $note->id,
        ]), [
            'subject' => 'Updated Subject',
            'content' => 'Updated Content',
        ])
        ->assertNotFound();
});

it('sanitizes HTML content when updating a note', function () {
    $note = Note::factory()
        ->forOrganisation($this->organisation)
        ->create([
            'content' => 'Original Content',
        ]);

    $htmlContent = '<p>This is <strong>bold</strong> text with <br> line breaks and <script>alert("xss")</script> malicious content</p>';

    actingAs($this->user)
        ->patchJson(route('api.v2.organisations.notes.update', [
            'organisation' => $this->organisation->id,
            'note' => $note->id,
        ]), [
            'subject' => 'HTML Subject',
            'content' => $htmlContent,
        ])
        ->assertNoContent();

    expect($note->refresh())
        ->html_content->toBe('<p>This is <strong>bold</strong> text with <br> line breaks and malicious content</p>')
        ->content->toBe("This is bold text with\nline breaks and malicious content")
        ->subject->toBe('HTML Subject');
});
