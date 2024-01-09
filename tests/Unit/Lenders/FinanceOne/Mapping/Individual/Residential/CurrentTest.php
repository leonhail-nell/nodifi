<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential\Current;
use App\Models\Application\Address;
use App\Models\Application\Occupancy;
use Illuminate\Support\Facades\Date;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps current occupancy', function () {
    expect(
        Current::fromOccupancy($this->application->primaryApplicant()->current_occupancy)->toArray()
    )->toMatchSnapshot();
});

it('correctly sends number of individuals on lease', function () {
    $this->application->primaryApplicant()->occupancies()->delete();

    $currentOccupancy = $this->application->primaryApplicant()->occupancies()->save(
        Occupancy::factory()->rentingAgent()->create([
            'start_date' => Date::parse('2022-01-01'),
            'occupancy_situation' => 'Current',
            'lender' => [
                'financeOne' => [
                    'numberOfIndividualOnLease' => 2,
                ],
            ],
        ])
    );

    $currentAddress = $this->application->addresses()->save(
        Address::factory()->create()
    );

    $currentAddress->occupancies()->save($currentOccupancy);

    $occupancy = Current::fromOccupancy($currentOccupancy)->toArray();

    expect($currentOccupancy->lender->financeOne->numberOfIndividualOnLease)->toEqual($occupancy['numberOfIndividualsOnLease']);
});

it('returns sanitize reference phone', function () {
    $occupancy = $this->application->primaryApplicant()->occupancies->first();

    $occupancy->application->references->first->isLandlord()->forceFill([
        'phone' => '(03) 936 96399',
    ])->save();

    expect(Current::fromOccupancy($occupancy)->toArray()['contact']['phone'])->toBe('0393696399');
});
