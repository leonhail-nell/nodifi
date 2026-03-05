<?php

declare(strict_types=1);

namespace Tests\Feature\Lodata;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use Illuminate\Support\Facades\Queue;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;
use function Pest\Laravel\patchJson;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('clones an application when a source is specified on creation', function () {
    $this->actingAs($this->resolveActor('admin'));

    $source = Application::factory()->consumerJoint()->owned()->create();
    expect(Application::count())->toBe(1);

    postJson('/odata/Applications', [
        'user_id' => $source->owner_user_id,
        'group_id' => $source->group_id,
        'source_application_id' => $source->id,
    ]);

    expect(Application::count())->toBe(2);
    $clone = Application::whereNot('id', $source->id)->first();

    expect($clone->source_application_id)->toBe($source->id);
    expect($clone->clone)->toBeTruthy();
    expect($clone->owner_user_id)->toBe($source->owner_user_id);
    expect($clone->group_id)->toBe($source->group_id);
    expect($clone->assets->count())->toBe($source->assets->count());
    expect($clone->liabilities->count())->toBe($source->liabilities->count());
    expect($clone->people->count())->toBe($source->people->count());

    expect($clone)
        ->status->toBe(ApplicationStatus::new())
        ->stage->toBe(ApplicationStage::new());
});

it('returns associated purchase descriptions when present', function () {
    test()->actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->consumerIndividual()->owned($actor)->create();

    // Set the description of the included purchase to something predictable
    $application->purchases()->update(['description' => 'Some test description']);

    // Add another purchase to assert our expectation for multiple purchases
    $application->purchases()->save(Purchase::factory([
        'description' => 'Some other test description',
    ])->make());

    getJson("/odata/Applications({$application->id})")
        ->tap(function (TestResponse $r) {
            expect(json_decode($r->streamedContent()))
                ->description->toBe('Some test description, Some other test description');
        });
});

it('filters out empty purchase descriptions when present', function () {
    test()->actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->consumerIndividual()->owned($actor)->create();

    // Set the description of the included purchase to empty string
    $application->purchases()->update(['description' => ' ']);

    // Add another purchase to assert our expectation for multiple purchases
    $application->purchases()->save(Purchase::factory([
        'description' => 'Some other test description',
    ])->make());

    getJson("/odata/Applications({$application->id})")
        ->tap(function (TestResponse $r) {
            expect(json_decode($r->streamedContent()))
                ->description->toBe('Some other test description');
        });
});

it('returns empty string when purchase descriptions when present', function () {
    test()->actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->consumerIndividual()->owned($actor)->create();

    // Set the description of the included purchase to something predictable
    $application->purchases()->update(['description' => null]);

    getJson("/odata/Applications({$application->id})")
        ->assertOk()
        ->tap(function (TestResponse $r) {
            expect(json_decode($r->streamedContent()))->description->toBe('');
        });
});

it('syncs application when settled', function () {
    $application = Application::factory()
        ->for(Group::factory()->nodifiCrm())
        ->withLoan()->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

    Queue::fake();

    $this->actingAs($actor);

    patchJson("/odata/Applications({$application->id})", [
        'status' => (string) ApplicationStatus::closedWon(),
        'stage' => (string) ApplicationStage::closedWon(),
        'settlement_date' => '2024-01-01',
    ])
        ->assertOk();

    expect($application->refresh())
        ->settlement_date->format('Y-m-d')->toBe('2024-01-01')
        ->status->value->toBe((string) ApplicationStatus::closedWon())
        ->stage->value->toBe((string) ApplicationStage::closedWon());

    Queue::assertPushed(SyncTRODataToNodifiCrm::class, 1);
    Queue::assertPushed(SyncApplicationToNodifiCrm::class, 1);
});

it('creates the application folder structures on creation', function () {
    Queue::fake();

    $actor = $this->resolveActor('user');
    $this->actingAs($actor);

    postJson('/odata/Applications', [
        'user_id' => $actor->id,
        'group_id' => $actor->groups->first()->id,
    ])
        ->assertCreated();

    Queue::assertPushed(CreateFoldersForApplication::class, 1);
});

it('exposes the box folder id on the application', function () {
    test()->actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->withBox()->owned($actor)->create();
    $application->refresh();
    $application->box->update(['folder' => 5544332211]);

    getJson("/odata/Applications({$application->id})")
        ->tap(function (TestResponse $r) {
            expect(json_decode($r->streamedContent()))
                ->box_folder_id->toBe('5544332211');
        });
});

it('exposes the enquiry reference on the application', function () {
    test()->actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->owned($actor)->create([
        'enquiry_reference' => 'AB-2345',
    ]);

    getJson("/odata/Applications({$application->id})")
        ->tap(function (TestResponse $r) {
            expect(json_decode($r->streamedContent()))
                ->enquiry_reference->toBe('AB-2345');
        });
});

it('allows the enquiry reference to be updated', function () {
    Queue::fake();

    $actor = $this->resolveActor('user');
    $this->actingAs($actor);

    $application = Application::factory()->owned($actor)->create();

    patchJson("/odata/Applications({$application->id})", [
        'enquiry_reference' => 'SF-99999',
    ])->assertOk();

    expect($application->refresh())
        ->enquiry_reference->toBe('SF-99999');
});

it('updates the partner split', function () {
    Queue::fake();

    $application = Application::factory()
        ->for(Group::factory()->nodifiCrm())
        ->withLoan([
            'actual_partner_split' => null,
        ])
        ->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

    $this->actingAs($actor);

    patchJson("/odata/Applications({$application->id})", [
        'partner_split' => 100.45,
    ])->assertOk();

    expect($application->refresh())
        ->actual_partner_split->toBe(100.45)
        ->and($application->loan->refresh())
        ->actual_partner_split->toBe(100.45);
});
