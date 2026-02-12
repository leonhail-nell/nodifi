<?php

declare(strict_types=1);

use App\Crm\Enums\ScratchpadEntityType;
use App\Crm\Http\Controllers\UpdateScratchpadController;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Collection;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Model;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->actor = User::factory()
        ->hasAttached($this->brokerGroup)
        ->create([
            'default_group_id' => $this->brokerGroup->id,
        ]);

    $this->otherGroup = Group::factory()->newcrm()->create();

    $this->otherUser = User::factory()
        ->hasAttached($this->otherGroup)
        ->create(['default_group_id' => $this->otherGroup->id]);

    actingAs($this->actor);
});

describe(UpdateScratchpadController::class, function () {
    describe('validation', function () {
        it('returns 422 when content field is missing', function (string $entityId, string $entityType) {
            patchJson(route('api.v2.scratchpad.update', [
                'scratchpadEntity' => $entityType,
                'id' => $entityId,
            ]), [])
                ->assertUnprocessable()
                ->assertJsonValidationErrors(['content']);
        })->with([
            'Individual entity' => [
                fn () => Individual::factory()
                    ->ownedByBrokerGroup($this->brokerGroup)
                    ->create()
                    ->getKey(),
                ScratchpadEntityType::Individuals->value,
            ],
        ]);

        it('allows empty string content', function () {
            $individual = Individual::factory()
                ->ownedByBrokerGroup($this->brokerGroup)
                ->create();

            patchJson(route('api.v2.scratchpad.update', [
                'scratchpadEntity' => ScratchpadEntityType::Individuals->value,
                'id' => $individual->getKey(),
            ]), ['content' => ''])
                ->assertOk();
        });

        it('returns 422 when content exceeds maximum length', function () {
            $individual = Individual::factory()
                ->ownedByBrokerGroup($this->brokerGroup)
                ->create();

            patchJson(route('api.v2.scratchpad.update', [
                'scratchpadEntity' => ScratchpadEntityType::Individuals->value,
                'id' => $individual->getKey(),
            ]), ['content' => str_repeat('a', 50001)])
                ->assertUnprocessable()
                ->assertJsonValidationErrors(['content']);
        });

        it('returns 404 for invalid entity type', function () {
            patchJson(route('api.v2.scratchpad.update', [
                'scratchpadEntity' => 'invalid-entity-type',
                'id' => '1',
            ]), ['content' => 'Test content'])
                ->assertNotFound();
        });

        it('returns 404 when entity not found', function (string $entityType) {
            patchJson(route('api.v2.scratchpad.update', [
                'scratchpadEntity' => $entityType,
                'id' => '999999999999999999',
            ]), ['content' => 'Test content'])
                ->assertNotFound();
        })->with(['individuals', 'organisations', 'applications', 'collections']);
    });

    describe('updating', function () {
        it('updates scratchpad content for entity', function (string $entityId, string $entityType) {
            patchJson(route('api.v2.scratchpad.update', [
                'scratchpadEntity' => $entityType,
                'id' => $entityId,
            ]), ['content' => '<p>Updated scratchpad content</p>'])
                ->assertOk()
                ->tap(fn ($response) => expect($response->json())
                    ->id->not->toBeNull()
                    ->entityType->toBe($entityType)
                    ->content->toContain('Updated scratchpad content'));
        })->with([
            'Individual entity' => [
                fn () => Individual::factory()
                    ->ownedByBrokerGroup($this->brokerGroup)
                    ->create()
                    ->getKey(),
                ScratchpadEntityType::Individuals->value,
            ],
            'Organisation entity' => [
                fn () => Organisation::factory()
                    ->ownedByBrokerGroup($this->brokerGroup)
                    ->create()
                    ->getKey(),
                ScratchpadEntityType::Organisations->value,
            ],
            'Application entity' => [
                fn () => Application::factory()
                    ->for($this->brokerGroup)
                    ->owned($this->actor)
                    ->create()
                    ->guid,
                ScratchpadEntityType::Applications->value,
            ],
            'Collection entity' => [
                fn () => Collection::factory()
                    ->ownedBy($this->actor)
                    ->ownedByBrokerGroup($this->brokerGroup)
                    ->create()
                    ->getKey(),
                ScratchpadEntityType::Collections->value,
            ],
        ]);

        it('updates existing scratchpad content', function (Model $entity, string $entityType) {
            $scratchpad = $entity->getOrCreateScratchpad($this->actor);
            $scratchpad->update(['content' => 'Original content']);

            patchJson(route('api.v2.scratchpad.update', [
                'scratchpadEntity' => $entityType,
                'id' => $entityType === ScratchpadEntityType::Applications->value ? $entity->guid : $entity->getKey(),
            ]), ['content' => '<p>New content</p>'])
                ->assertOk()
                ->tap(fn ($response) => expect($response->json())
                    ->id->toBe($scratchpad->id)
                    ->content->toContain('New content'));
        })->with([
            'Handles Individual entity' => [
                fn () => Individual::factory()
                    ->ownedByBrokerGroup($this->brokerGroup)
                    ->create(),
                ScratchpadEntityType::Individuals->value,
            ],
        ]);

        it('handles sequential updates correctly', function () {
            $individual = Individual::factory()
                ->ownedByBrokerGroup($this->brokerGroup)
                ->create();

            $scratchpad = $individual->getOrCreateScratchpad($this->actor);

            patchJson(route('api.v2.scratchpad.update', [
                'scratchpadEntity' => ScratchpadEntityType::Individuals->value,
                'id' => $individual->getKey(),
            ]), ['content' => '<p>Update 1</p>'])
                ->assertOk();

            patchJson(route('api.v2.scratchpad.update', [
                'scratchpadEntity' => ScratchpadEntityType::Individuals->value,
                'id' => $individual->getKey(),
            ]), ['content' => '<p>Update 2</p>'])
                ->assertOk()
                ->tap(fn ($response) => expect($response->json())
                    ->content->toContain('Update 2'))
                ->tap(fn () => expect($scratchpad->refresh()->html_content)
                    ->toContain('Update 2'));
        });

        it('preserves todo list html with data-checked attributes', function () {
            $individual = Individual::factory()
                ->ownedByBrokerGroup($this->brokerGroup)
                ->create();

            $todoListContent = '<ul data-type="taskList"><li data-checked="true" data-type="taskItem"><label><input type="checkbox" checked="checked"><span>Checked item</span></label></li><li data-checked="false" data-type="taskItem"><label><input type="checkbox"><span>Unchecked item</span></label></li></ul>';

            patchJson(route('api.v2.scratchpad.update', [
                'scratchpadEntity' => ScratchpadEntityType::Individuals->value,
                'id' => $individual->getKey(),
            ]), ['content' => $todoListContent])
                ->assertOk()
                ->tap(fn ($response) => expect($response->json())
                    ->content->toContain('data-type="taskList"')
                    ->content->toContain('data-checked="true"')
                    ->content->toContain('data-checked="false"')
                    ->content->toContain('data-type="taskItem'));
        });
    });

    describe('authorisation', function () {
        it('prevents updating entity from another group', function (Model $entity, string $entityType) {
            patchJson(route('api.v2.scratchpad.update', [
                'scratchpadEntity' => $entityType,
                'id' => $entityType === ScratchpadEntityType::Applications->value ? $entity->guid : $entity->getKey(),
            ]), ['content' => 'Test content'])
                ->assertForbidden();
        })->with([
            'Handles Individual entity' => [
                fn () => Individual::factory()
                    ->ownedByBrokerGroup($this->otherGroup)
                    ->create(),
                ScratchpadEntityType::Individuals->value,
            ],
            'Handles Organisation entity' => [
                fn () => Organisation::factory()
                    ->ownedByBrokerGroup($this->otherGroup)
                    ->create(),
                ScratchpadEntityType::Organisations->value,
            ],
            'Handles Application entity' => [
                fn () => Application::factory()
                    ->for($this->otherGroup)
                    ->owned($this->otherUser)
                    ->create(),
                ScratchpadEntityType::Applications->value,
            ],
            'Handles Collection entity' => [
                fn () => Collection::factory()
                    ->ownedBy($this->otherUser)
                    ->ownedByBrokerGroup($this->otherGroup)
                    ->create(),
                ScratchpadEntityType::Collections->value,
            ],
        ]);
    });
});
