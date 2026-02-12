<?php

declare(strict_types=1);

use App\Crm\Enums\ScratchpadEntityType;
use App\Crm\Http\Controllers\GetScratchpadController;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Collection;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Model;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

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

describe(GetScratchpadController::class, function () {
    describe('validation', function () {
        it('returns 404 for invalid entity type', function () {
            getJson(route('api.v2.scratchpad.show', [
                'scratchpadEntity' => 'invalid-entity-type',
                'id' => '1',
            ]))
                ->assertNotFound();
        });

        it('returns 404 when entity not found', function (string $entityType) {
            getJson(route('api.v2.scratchpad.show', [
                'scratchpadEntity' => $entityType,
                'id' => '999999999999999999',
            ]))
                ->assertNotFound();
        })->with(['individuals', 'organisations', 'applications', 'collections']);
    });

    describe('retrieval', function () {
        it('creates scratchpad for entity if it does not exist', function (string $entityId, string $entityType) {
            $response = getJson(route('api.v2.scratchpad.show', [
                'scratchpadEntity' => $entityType,
                'id' => $entityId,
            ]))
                ->assertCreated();

            expect($response->json())
                ->id->not->toBeNull()
                ->entityType->toBe($entityType)
                ->content->toBe('');
        })->with([
            'Handles Individual entity' => [
                fn () => Individual::factory()
                    ->ownedByBrokerGroup($this->brokerGroup)
                    ->create()
                    ->getKey(),
                ScratchpadEntityType::Individuals->value,
            ],
            'Handles Organisation entity' => [
                fn () => Organisation::factory()
                    ->ownedByBrokerGroup($this->brokerGroup)
                    ->create()
                    ->getKey(),
                ScratchpadEntityType::Organisations->value,
            ],
            'Handles Application entity' => [
                fn () => Application::factory()
                    ->for($this->brokerGroup)
                    ->owned($this->actor)
                    ->create()
                    ->guid,
                ScratchpadEntityType::Applications->value,
            ],
            'Handles Collection entity' => [
                fn () => Collection::factory()
                    ->ownedBy($this->actor)
                    ->ownedByBrokerGroup($this->brokerGroup)
                    ->create()
                    ->getKey(),
                ScratchpadEntityType::Collections->value,
            ],
        ]);

        it('returns existing scratchpad for entity', function (Model $entity, string $entityType) {
            $scratchpad = $entity->getOrCreateScratchpad($this->actor);
            $scratchpad->update(['content' => 'Test scratchpad content']);

            $response = getJson(route('api.v2.scratchpad.show', [
                'scratchpadEntity' => $entityType,
                'id' => $entityType === ScratchpadEntityType::Applications->value ? $entity->guid : $entity->getKey(),
            ]))
                ->assertOk();

            expect($response->json())
                ->id->toBe($scratchpad->id)
                ->entityType->toBe($entityType)
                ->content->toBe('Test scratchpad content');
        })->with([
            'Handles Individual entity' => [
                fn () => Individual::factory()
                    ->ownedByBrokerGroup($this->brokerGroup)
                    ->create(),
                ScratchpadEntityType::Individuals->value,
            ],
            'Handles Organisation entity' => [
                fn () => Organisation::factory()
                    ->ownedByBrokerGroup($this->brokerGroup)
                    ->create(),
                ScratchpadEntityType::Organisations->value,
            ],
            'Handles Application entity' => [
                fn () => Application::factory()
                    ->for($this->brokerGroup)
                    ->owned($this->actor)
                    ->create(),
                ScratchpadEntityType::Applications->value,
            ],
            'Handles Collection entity' => [
                fn () => Collection::factory()
                    ->ownedBy($this->actor)
                    ->ownedByBrokerGroup($this->brokerGroup)
                    ->create(),
                ScratchpadEntityType::Collections->value,
            ],
        ]);

        it('returns scratchpad with todo list html containing data-checked attributes', function () {
            $individual = Individual::factory()
                ->ownedByBrokerGroup($this->brokerGroup)
                ->create();

            $todoListContent = '<ul data-type="taskList"><li data-checked="true" data-type="taskItem"><label><input type="checkbox" checked="checked"><span>Checked item</span></label></li><li data-checked="false" data-type="taskItem"><label><input type="checkbox"><span>Unchecked item</span></label></li></ul>';

            $scratchpad = $individual->getOrCreateScratchpad($this->actor);
            $scratchpad->html_content = $todoListContent;
            $scratchpad->save();

            getJson(route('api.v2.scratchpad.show', [
                'scratchpadEntity' => ScratchpadEntityType::Individuals->value,
                'id' => $individual->getKey(),
            ]))
                ->assertOk()
                ->tap(fn ($response) => expect($response->json())
                    ->content->toContain('data-type="taskList"')
                    ->content->toContain('data-checked="true"')
                    ->content->toContain('data-checked="false"')
                    ->content->toContain('data-type="taskItem'));
        });
    });

    describe('authorisation', function () {
        it('prevents access to entity from another group', function (Model $entity, string $entityType) {
            getJson(route('api.v2.scratchpad.show', [
                'scratchpadEntity' => $entityType,
                'id' => $entityType === ScratchpadEntityType::Applications->value ? $entity->guid : $entity->getKey(),
            ]))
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
