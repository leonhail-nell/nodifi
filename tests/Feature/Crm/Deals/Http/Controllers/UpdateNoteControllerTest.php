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

it('can update a note for a deal', function () {
    $note = Note::factory()
        ->forApplication($this->application)
        ->create([
            'content' => 'Original Content',
            'subject' => 'Original Subject',
            'created_by_id' => $this->user->id,
        ]);

    actingAs($this->user)
        ->patchJson(route('api.v2.deals.notes.update', [
            'application' => $this->application->guid,
            'brokerNote' => $note->id,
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
        ->forApplication($this->application)
        ->create([
        ]);

    actingAs($this->user)
        ->patchJson(route('api.v2.deals.notes.update', [
            'application' => $this->application->guid,
            'brokerNote' => $note->id,
        ]))
        ->assertStatus(422)
        ->assertJsonValidationErrors([
            'subject',
            'content',
        ]);
});

it('validates subject max length when updating a note', function () {
    $note = Note::factory()
        ->forApplication($this->application)
        ->create([
        ]);

    actingAs($this->user)
        ->patchJson(route('api.v2.deals.notes.update', [
            'application' => $this->application->guid,
            'brokerNote' => $note->id,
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
        ->forApplication($this->application)
        ->create([
        ]);

    actingAs($this->user)
        ->patchJson(route('api.v2.deals.notes.update', [
            'application' => $this->application->guid,
            'brokerNote' => $note->id,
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
        ->forApplication($this->application)
        ->create([
        ]);

    actingAs($this->user)
        ->patchJson(route('api.v2.deals.notes.update', [
            'application' => $this->application->guid,
            'brokerNote' => $note->id,
        ]), [
            'subject' => 'Valid Subject',
            'content' => ['invalid' => 'array'],
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors([
            'content',
        ]);
});

it('cannot update a note belonging to different application', function () {
    $otherGroup = Group::factory()->newcrm()->create();
    $otherApplication = Application::factory()
        ->for($otherGroup, 'group')
        ->create();

    $note = Note::factory()
        ->forApplication($otherApplication)
        ->create();

    actingAs($this->user)
        ->patchJson(route('api.v2.deals.notes.update', [
            'application' => $this->application->guid,
            'brokerNote' => $note->id,
        ]), [
            'subject' => 'Updated Subject',
            'content' => 'Updated Content',
        ])
        ->assertNotFound();
});

it('sanitizes HTML content when updating a note', function () {
    $note = Note::factory()
        ->forApplication($this->application)
        ->create([
            'content' => 'Original Content',
        ]);

    $htmlContent = '<p>This is <strong>bold</strong> text with <br> line breaks and <script>alert("xss")</script> malicious content</p>';

    actingAs($this->user)
        ->patchJson(route('api.v2.deals.notes.update', [
            'application' => $this->application->guid,
            'brokerNote' => $note->id,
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
