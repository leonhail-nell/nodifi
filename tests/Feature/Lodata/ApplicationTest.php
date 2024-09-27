<?php

declare(strict_types=1);

namespace Tests\Feature\Lodata;

use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Models\Application\Group;
use App\Models\Application\Loan;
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

uses(TenantedTestCase::class)->group('Calculators', 'AmortisationCalculator');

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
                ->next_twelve_months_payments->toBe('15279.86')
                ->loan_repayment->toBe('1207.26')
                ->remaining_loan_balance->toBe('84313.82')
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

it('returns floaty fields as floats', function () {
    test()->actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()
        ->has(Loan::factory([
            'actual_base_rate' => 8.54,
            'actual_customer_rate' => 9.75,
            'actual_balloon' => 10_000.50,
            'actual_total_amount_financed' => 66_999.99,
            'actual_bank_fees' => 234.56,
            'actual_broker_fee' => 345.67,
            'actual_broker_commission_inc_gst' => 34.56,
            'actual_account_fee' => 25.95,
            'actual_risk_fee' => 12.34,
            'actual_ppsr_fee' => 23.45,
            'payout_quote' => 11_234.56,
            'actual_payout_amount' => 11_235.10,
            'actual_other_bank_fees' => 45.67,
        ]))
        ->owned($actor)
        ->create();

    getJson("/odata/Applications({$application->id})")
        ->assertOk()
        ->tap(function (TestResponse $r) {
            expect(json_decode($r->streamedContent()))
                ->base_rate->toBe(8.54)
                ->customer_rate->toBe(9.75)
                ->balloon->toBe(10_000.50)
                ->total_amount_financed->toBe(66_999.99)
                ->bank_fees->toBe(234.56)
                ->broker_fee->toBe(345.67)
                ->broker_commission_inc_gst->toBe(34.56)
                ->account_fee->toBe(25.95)
                ->risk_fee->toBe(12.34)
                ->ppsr_fee->toBe(23.45)
                ->payout_quote->toBe(11_234.56)
                ->actual_payout_amount->toBe(11_235.10)
                ->actual_other_bank_fees->toBe(45.67);
        });
});

it('syncs application when settled', function () {
    Queue::fake();

    $application = Application::factory()
        ->for(Group::factory()->nodifiCrm())
        ->withLoan()->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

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

    Queue::assertPushed(SyncTRODataToNodifiCrm::class);
    Queue::assertPushed(SyncApplicationToNodifiCrm::class);
});
