<?php

declare(strict_types=1);

use App\Crm\Enums\ScratchpadEntityType;
use App\Crm\Http\Controllers\ConvertScratchpadToNoteController;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Collection;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Model;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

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

describe(ConvertScratchpadToNoteController::class, function () {
    describe('validation', function () {
        it('returns 404 for invalid entity type', function () {
            postJson(route('api.v2.scratchpad.convert-to-note', [
                'scratchpadEntity' => 'invalid-entity-type',
                'id' => '1',
            ]))
                ->assertNotFound();
        });

        it('returns 404 when entity not found', function (string $entityType) {
            postJson(route('api.v2.scratchpad.convert-to-note', [
                'scratchpadEntity' => $entityType,
                'id' => '999999999999999999',
            ]))
                ->assertNotFound();
        })->with(['individuals', 'organisations', 'applications', 'collections']);

        it('returns 422 for Collection entity', function () {
            $collection = Collection::factory()
                ->ownedBy($this->actor)
                ->ownedByBrokerGroup($this->brokerGroup)
                ->create();

            postJson(route('api.v2.scratchpad.convert-to-note', [
                'scratchpadEntity' => ScratchpadEntityType::Collections->value,
                'id' => $collection->getKey(),
            ]))
                ->assertUnprocessable()
                ->assertJsonValidationErrors(['entity']);
        });
    });

    describe('conversion', function () {
        it('converts scratchpad to note and creates new scratchpad for CRM entities', function (Model $entity, string $entityType) {
            $entity->getOrCreateScratchpad($this->actor)
                ->forceFill(['html_content' => 'Original scratchpad content'])
                ->save();

            postJson(route('api.v2.scratchpad.convert-to-note', [
                'scratchpadEntity' => $entityType,
                'id' => $entity->getKey(),
            ]))
                ->assertNoContent();

            $notes = $entity->refresh()->notes()->oldest()->get();

            expect($notes)
                ->toHaveCount(2)
                ->and($notes->first()->is_scratchpad)->toBeFalse()
                ->and($notes->first()->subject)->toBe('Scratchpad')
                ->and($notes->last()->is_scratchpad)->toBeTrue()
                ->and($notes->last()->html_content)->toBeEmpty();
        })->with([
            'Individual entity' => [
                fn () => Individual::factory()
                    ->ownedByBrokerGroup($this->brokerGroup)
                    ->create(),
                ScratchpadEntityType::Individuals->value,
            ],
            'Organisation entity' => [
                fn () => Organisation::factory()
                    ->ownedByBrokerGroup($this->brokerGroup)
                    ->create(),
                ScratchpadEntityType::Organisations->value,
            ],
        ]);

        it('converts scratchpad to note and creates new scratchpad for Application', function () {
            $application = Application::factory()
                ->for($this->brokerGroup)
                ->owned($this->actor)
                ->create();

            $application->getOrCreateScratchpad($this->actor)
                ->forceFill(['html_content' => 'Original scratchpad content'])
                ->save();

            postJson(route('api.v2.scratchpad.convert-to-note', [
                'scratchpadEntity' => ScratchpadEntityType::Applications->value,
                'id' => $application->guid,
            ]))
                ->assertNoContent();

            $notes = $application->refresh()->brokerNotes()->oldest()->get();

            expect($notes)
                ->toHaveCount(2)
                ->and($notes->first()->is_scratchpad)->toBeFalse()
                ->and($notes->first()->subject)->toBe('Scratchpad')
                ->and($notes->last()->is_scratchpad)->toBeTrue()
                ->and($notes->last()->html_content)->toBeEmpty();
        });

        it('handles empty scratchpad conversion', function () {
            $individual = Individual::factory()
                ->ownedByBrokerGroup($this->brokerGroup)
                ->create();

            $individual->getOrCreateScratchpad($this->actor);

            postJson(route('api.v2.scratchpad.convert-to-note', [
                'scratchpadEntity' => ScratchpadEntityType::Individuals->value,
                'id' => $individual->getKey(),
            ]))
                ->assertNoContent();

            $notes = $individual->refresh()->notes()->oldest()->get();

            expect($notes)
                ->toHaveCount(2)
                ->and($notes->first()->is_scratchpad)->toBeFalse()
                ->and($notes->last()->is_scratchpad)->toBeTrue();
        });
    });

    describe('authorisation', function () {
        it('prevents converting entity from another group', function (Model $entity, string $entityType) {
            postJson(route('api.v2.scratchpad.convert-to-note', [
                'scratchpadEntity' => $entityType,
                'id' => $entityType === ScratchpadEntityType::Applications->value ? $entity->guid : $entity->getKey(),
            ]))
                ->assertForbidden();
        })->with([
            'Individual entity' => [
                fn () => Individual::factory()
                    ->ownedByBrokerGroup($this->otherGroup)
                    ->create(),
                ScratchpadEntityType::Individuals->value,
            ],
            'Organisation entity' => [
                fn () => Organisation::factory()
                    ->ownedByBrokerGroup($this->otherGroup)
                    ->create(),
                ScratchpadEntityType::Organisations->value,
            ],
            'Application entity' => [
                fn () => Application::factory()
                    ->for($this->otherGroup)
                    ->owned($this->otherUser)
                    ->create(),
                ScratchpadEntityType::Applications->value,
            ],
        ]);
    });
});
