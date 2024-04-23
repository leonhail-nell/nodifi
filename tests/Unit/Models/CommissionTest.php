<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Commission;
use App\Models\Application\Group;
use App\Nodifi\Enum\Kinds\Commission as CommissionKind;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Models');

it('correctly sets kind name', function (callable $kind, string $expected): void {
    expect(
        Commission::factory()->make([
            'kind_id' => $kind(),
        ])->kind_name->label
    )->toBe($expected);
})->with('commissionKindProvider');

it('correctly sets gst', function (): void {
    expect(
        Commission::factory()->make([
            'expected_value_ex_gst' => 10000.0,
        ])->gst->toFloat()
    )->toBe(1000.0);
});

it('correctly sets expected total ex gst', function (): void {
    expect(
        Commission::factory()->make([
            'expected_value_ex_gst' => 10000.0,
        ])->expected_total_ex_gst->toFloat()
    )->toBe(11000.0);
});

it('correctly sets date settled', function (): void {
    $application = Application::factory()->withCommission()->create([
        'settlement_date' => Date::create('2024-04-12'),
    ]);

    expect($application->commissions->first()->date_settled->format('Y-m-d'))->toBe('2024-04-12');
});

it('correctly sets applicant name', function (): void {
    $application = Application::factory()->consumerIndividual()->withCommission()->create();

    expect($application->commissions->first()->applicant_name)->toBe('Jane Smith');
});

it('correctly sets introducer business', function (): void {
    $application = Application::factory()->commercialEntity()->withCommission()->create();
    $application->primaryBusiness()->update([
        'business_legal_name' => 'Vianca Corporation',
    ]);

    expect($application->commissions->first()->introducer_business)->toBe('Vianca Corporation');
});

it('correctly sets introducer name', function (): void {
    $application = Application::factory()->consumerIndividual()->withCommission()->create();
    $application->primaryApplicant()->update([
        'first_name' => 'Vianca',
        'middle_name' => 'Aquino',
        'last_name' => 'Manuel',
    ]);

    expect($application->commissions->first()->introducer_name)->toBe('Vianca Aquino Manuel');
});

it('correctly sets owner group name', function (): void {
    $application = Application::factory()->withOwner()->withCommission()->create();
    $application->owner->groups()->sync(
        Group::factory()->create([
            'name' => 'Denice Commission Organisation',
        ])->id
    );
    $application->owner->defaultGroup()->associate($application->owner->groups->first())->save();

    expect($application->commissions->first()->owner_group_name)->toBe('Denice Commission Organisation');
});

it('correctly sets owner user name', function (): void {
    $application = Application::factory()->withOwner()->withCommission()->create();
    $application->owner->update([
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);

    expect($application->commissions->first()->owner_user_name)->toBe('John Doe');
});

it('correctly connects the activity log', function (): void {
    $commission = Commission::factory()->create();
    $activity = $commission->activities->last();

    expect($activity)
        ->subject_id->toBe($commission->id)
        ->subject_type->toBe('commissions');
});

it('correctly logs model create activity', function (): void {
    $commission = Commission::factory()->create();
    $activity = $commission->activities->last();

    expect($activity)
        ->subject_id->toBe($commission->id)
        ->subject_type->toBe('commissions')
        ->description->toBe('This model has been created');
});

it('correctly logs model update activity', function (): void {
    $commission = Commission::factory()->create([
        'supplier_name' => 'Vianca Aquino',
        'supplier_reference' => 'Original reference name',
    ]);
    $commission->update([
        'supplier_name' => 'Denice Aquino',
        'supplier_reference' => 'Reference name changed',
    ]);
    $activity = $commission->activities->last();

    expect($activity)
        ->subject_id->toBe($commission->id)
        ->subject_type->toBe('commissions')
        ->description->toBe('This model has been updated');
    expect($activity->changes->first()['supplier_name'])->toBe('Vianca Aquino');
    expect($activity->changes->first()['supplier_reference'])->toBe('Original reference name');
    expect($activity->changes->last()['supplier_name'])->toBe('Denice Aquino');
    expect($activity->changes->last()['supplier_reference'])->toBe('Reference name changed');
});

dataset('commissionKindProvider', function () {
    yield 'Aggregator Commission' => [fn () => CommissionKind::aggregatorCommission(), 'Aggregator Commission'];
    yield 'Brokerage' => [fn () => CommissionKind::brokerage(), 'Brokerage'];
    yield 'Clawback' => [fn () => CommissionKind::clawback(), 'Clawback'];
    yield 'Origination Fee' => [fn () => CommissionKind::originationFee(), 'Origination Fee'];
});
