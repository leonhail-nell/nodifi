<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\SubmitApplication;
use App\Lenders\Integrations\FinanceOne\Enum\MotorVehicleType;
use App\Models\Application\Purchase;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('ensures policy purchases are excluded from submission', function () {
    $this->application->purchases()->delete();

    $this->application->purchases()->save(
        Purchase::factory()->insurance()->create([
            'cash_deposit' => 20000,
        ])
    );

    $this->application->purchases()->save(
        Purchase::factory()->warranty()->create([
            'cash_deposit' => 30000,
        ])
    );

    $this->application->purchases()->save(
        Purchase::factory()->motorVehicle()->create([
            'cash_deposit' => 2500,
        ])
    );

    expect(SubmitApplication::fromApplication($this->application->fresh()))
        ->toBeInstanceOf(SubmitApplication::class)
        ->financial->deposit->toDecimal()->toBe('2500.00')
        ->security->motorVehicles->{0}->motorVehicleType->toBe(MotorVehicleType::sedan());
});
