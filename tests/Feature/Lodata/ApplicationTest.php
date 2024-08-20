<?php

declare(strict_types=1);

namespace Tests\Feature\Lodata;

use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Models\Application\Purchase;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;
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

it('returns filters out empty purchase descriptions when present', function () {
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

it('returns amortisation data in application response', function () {
    test()->travelTo('2024-08-19');

    test()->actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()
        ->consumerIndividual()
        ->owned($actor)
        ->has(Calculator::factory()->balancedAmortisation())
        ->create();

    getJson("/odata/Applications({$application->id})")
        ->assertOk()
        ->tap(function (TestResponse $r) {
            expect(json_decode($r->streamedContent()))
                ->next_twelve_months_payments->toBe('15392.72')
                ->loan_repayment->toBe('1217.52')
                ->remaining_loan_balance->toBe('86116.16')
                ->structured_loan_payments->toBe(<<<'TEXT'
Payment 25 (19/09/2026) - $2,000.00
Payment 36 (19/08/2027) - $1,500.00
TEXT);
        });
});

it('handles no amortisation report being available', function () {
    test()->actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()
        ->consumerIndividual()
        ->owned($actor)
        ->create();

    getJson("/odata/Applications({$application->id})")
        ->assertOk()
        ->tap(function (TestResponse $r) {
            expect(json_decode($r->streamedContent()))
                ->next_twelve_months_payments->toBe('0.00')
                ->loan_repayment->toBe('0.00')
                ->remaining_loan_balance->toBe('0.00')
                ->structured_loan_payments->toBe('');
        });
});
