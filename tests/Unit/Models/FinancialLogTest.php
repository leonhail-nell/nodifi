<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\FinancialLog;
use App\Models\Application\Group;
use App\Nodifi\Enum\Kinds\FinancialLog as FinancialLogKind;
use Illuminate\Support\Facades\Date;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use Saloon\Http\Faking\MockResponse;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Models');

beforeEach(function () {
    Saloon::fake([
        LoginApiUser::class => MockResponse::fixture('salesforce/user/auth'),
    ]);
});

it('correctly sets kind name', function (callable $kind, string $expected): void {
    expect(
        FinancialLog::factory()->make([
            'kind_id' => $kind(),
        ])->kind_name->label
    )->toBe($expected);
})->with('financialLogKindProvider');

it('correctly sets gst', function (): void {
    expect(
        FinancialLog::factory()->make([
            'expected_value_ex_gst' => 10000.0,
        ])->gst
    )->toBe(1000.0);
});

it('correctly sets expected total inc gst', function (): void {
    expect(
        FinancialLog::factory()->make([
            'expected_value_ex_gst' => 10000.0,
        ])->expected_total_inc_gst
    )->toBe(11000.0);
});

it('correctly sets date settled', function (): void {
    $application = Application::factory()->withFinancialLog()->create([
        'settlement_date' => Date::create('2024-04-12'),
    ]);

    expect($application->financialLogs->first()->date_settled->format('Y-m-d'))->toBe('2024-04-12');
});

it('correctly sets applicant name', function (): void {
    $application = Application::factory()->consumerIndividual()->withFinancialLog()->create();

    expect($application->financialLogs->first()->applicant_name)->toBe('Jane Smith');
});

it('correctly sets owner group name', function (): void {
    $application = Application::factory()->withOwner()->withFinancialLog()->create();
    $application->owner->groups()->sync(
        Group::factory()->create([
            'name' => 'Denice Commission Organisation',
        ])->id
    );
    $application->owner->defaultGroup()->associate($application->owner->groups->first())->save();

    expect($application->financialLogs->first()->owner_group_name)->toBe('Denice Commission Organisation');
});

it('correctly sets owner user name', function (): void {
    $application = Application::factory()->withOwner()->withFinancialLog()->create();
    $application->owner->update([
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);

    expect($application->financialLogs->first()->owner_user_name)->toBe('John Doe');
});

it('correctly connects the activity log', function (): void {
    $commission = FinancialLog::factory()->create();
    $activity = $commission->activities->last();

    expect($activity)
        ->subject_id->toEqual($commission->id)
        ->subject_type->toBe('financial-logs');
});

it('correctly logs model create activity', function (): void {
    $commission = FinancialLog::factory()->create();
    $activity = $commission->activities->last();

    expect($activity)
        ->subject_id->toEqual($commission->id)
        ->subject_type->toBe('financial-logs')
        ->description->toBe('This model has been created');
});

it('correctly logs model update activity', function (): void {
    $commission = FinancialLog::factory()->create([
        'supplier_name' => 'Vianca Aquino',
        'supplier_reference' => 'Original reference name',
    ]);
    $commission->update([
        'supplier_name' => 'Denice Aquino',
        'supplier_reference' => 'Reference name changed',
    ]);
    $activity = $commission->activities->last();

    expect($activity)
        ->subject_id->toEqual($commission->id)
        ->subject_type->toBe('financial-logs')
        ->description->toBe('This model has been updated');
    expect($activity->changes->first()['supplier_name'])->toBe('Vianca Aquino');
    expect($activity->changes->first()['supplier_reference'])->toBe('Original reference name');
    expect($activity->changes->last()['supplier_name'])->toBe('Denice Aquino');
    expect($activity->changes->last()['supplier_reference'])->toBe('Reference name changed');
});

it('correctly determine if its paid', function (): void {
    expect(
        FinancialLog::factory()->make([
            'date_paid' => Date::create('2024-04-12'),
        ])->paid
    )->toBeTrue();
});

it('calculates the variance including gst', function (float $expectedValueExGst, float $paidValueIncGst, float $expected) {
    $commission = FinancialLog::factory()->create([
        'expected_value_ex_gst' => $expectedValueExGst,
        'paid_value_inc_gst' => $paidValueIncGst,
    ]);

    expect($commission->variance_inc_gst)->toBe($expected);
})->with([
    [1000.0, 1100.0, 0.0],
    [1234.0, 1357.40, 0.0],
    [1234.0, 1457.40, 100.0],
]);

dataset('financialLogKindProvider', function () {
    yield 'Aggregator Commission' => [fn () => FinancialLogKind::aggregatorCommission(), 'Aggregator Commission'];

    yield 'Brokerage' => [fn () => FinancialLogKind::brokerage(), 'Brokerage'];

    yield 'Clawback' => [fn () => FinancialLogKind::clawback(), 'Clawback'];

    yield 'Origination Fee' => [fn () => FinancialLogKind::originationFee(), 'Origination Fee'];
});
