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

it('can create a note for an organisation', function () {
    actingAs($this->user)
        ->postJson(route('api.v2.organisations.notes.store', [
            'organisation' => $this->organisation->id,
        ]), [
            'subject' => 'Test Subject',
            'content' => 'Test Content',
        ])
        ->assertNoContent();

    expect(Note::first())
        ->content->toBe('Test Content')
        ->subject->toBe('Test Subject')
        ->createdBy->id->toBe($this->user->id)
        ->public->toBeFalse();
});

it('validates required fields when creating a note', function () {
    actingAs($this->user)
        ->postJson(route('api.v2.organisations.notes.store', [
            'organisation' => $this->organisation->id,
        ]))
        ->assertJsonValidationErrors([
            'subject',
            'content',
        ]);
});

it('validates subject max length when creating a note', function () {
    actingAs($this->user)
        ->postJson(route('api.v2.organisations.notes.store', [
            'organisation' => $this->organisation->id,
        ]), [
            'subject' => str_repeat('a', 256),
            'content' => 'Test Content',
        ])
        ->assertJsonValidationErrors([
            'subject',
        ]);
});

it('validates empty string values are rejected', function () {
    actingAs($this->user)
        ->postJson(route('api.v2.organisations.notes.store', [
            'organisation' => $this->organisation->id,
        ]), [
            'subject' => '',
            'content' => '',
        ])
        ->assertJsonValidationErrors([
            'subject',
            'content',
        ]);
});

it('validates whitespace-only values are rejected', function () {
    actingAs($this->user)
        ->postJson(route('api.v2.organisations.notes.store', [
            'organisation' => $this->organisation->id,
        ]), [
            'subject' => '   ',
            'content' => '   ',
        ])
        ->assertJsonValidationErrors([
            'subject',
            'content',
        ]);
});

it('validates subject at exactly 255 characters is accepted', function () {
    $subject = str_repeat('a', 255);

    actingAs($this->user)
        ->postJson(route('api.v2.organisations.notes.store', [
            'organisation' => $this->organisation->id,
        ]), [
            'subject' => $subject,
            'content' => 'Test Content',
        ])
        ->assertNoContent();

    expect(Note::first()->subject)->toBe($subject);
});

it('handles very long content with text field', function () {
    $longContent = str_repeat('This is a long content string. ', 1000);

    actingAs($this->user)
        ->postJson(route('api.v2.organisations.notes.store', [
            'organisation' => $this->organisation->id,
        ]), [
            'subject' => 'Test Subject',
            'content' => $longContent,
        ])
        ->assertNoContent();

    expect(Note::first()->content)
        ->toContain('This is a long content string.');
});

it('handles html content with text field', function () {
    $htmlContent = '<p>HTML <strong>content</strong> with <script>alert(\'malicious\')</script> code.</p>';

    actingAs($this->user)
        ->postJson(route('api.v2.organisations.notes.store', [
            'organisation' => $this->organisation->id,
        ]), [
            'subject' => 'Test Subject',
            'content' => $htmlContent,
        ])
        ->assertNoContent();

    expect(Note::first()->html_content)
        ->toBe('<p>HTML <strong>content</strong> with code.</p>');
});

it('validates non-string values are rejected', function () {
    actingAs($this->user)
        ->postJson(route('api.v2.organisations.notes.store', [
            'organisation' => $this->organisation->id,
        ]), [
            'subject' => 123,
            'content' => ['array', 'value'],
        ])
        ->assertJsonValidationErrors([
            'subject',
            'content',
        ]);
});

it('persists note with correct timestamps', function () {
    $beforeCreation = now()->subSecond();

    actingAs($this->user)
        ->postJson(route('api.v2.organisations.notes.store', [
            'organisation' => $this->organisation->id,
        ]), [
            'subject' => 'Test Subject',
            'content' => 'Test Content',
        ])
        ->assertNoContent();

    $afterCreation = now()->addSecond();
    $note = Note::first();

    expect($note)
        ->created_at->toBeGreaterThan($beforeCreation)
        ->updated_at->toBeGreaterThan($beforeCreation)
        ->created_at->toBeLessThan($afterCreation)
        ->updated_at->toBeLessThan($afterCreation);
});

it('correctly sets default values', function () {
    actingAs($this->user)
        ->postJson(route('api.v2.organisations.notes.store', [
            'organisation' => $this->organisation->id,
        ]), [
            'subject' => 'Test Subject',
            'content' => 'Test Content',
        ])
        ->assertNoContent();

    expect(Note::first())
        ->public->toBeFalse()
        ->deleted_at->toBeNull();
});

it('correctly establishes relationship with organisation', function () {
    actingAs($this->user)
        ->postJson(route('api.v2.organisations.notes.store', [
            'organisation' => $this->organisation->id,
        ]), [
            'subject' => 'Test Subject',
            'content' => 'Test Content',
        ])
        ->assertNoContent();

    $note = Note::first();

    expect($note)
        ->noteable_id->toBe((int) $this->organisation->id)
        ->noteable_type->toBe('organisations');
});

it('correctly establishes relationship with creating user', function () {
    actingAs($this->user)
        ->postJson(route('api.v2.organisations.notes.store', [
            'organisation' => $this->organisation->id,
        ]), [
            'subject' => 'Test Subject',
            'content' => 'Test Content',
        ])
        ->assertNoContent();

    $note = Note::first();

    expect($note->createdBy)
        ->id->toBe($this->user->id);

    expect($note->updatedBy)
        ->id->toBe($this->user->id);
});
