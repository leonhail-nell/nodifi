<?php

declare(strict_types=1);

use App\Lenders\Integrations\Plenti\DataTransferObjects\Expenses;
use App\Lenders\Integrations\Plenti\Enum\Frequency;
use App\Models\Application\Application;
use App\Models\Application\LivingExpense;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(Expenses::class, function () {
    it('correctly sums living expenses', function () {
        $application = Application::factory()
            ->consumerIndividual()
            ->withLoanSelectedLenderPlenti()
            ->create();

        $application->expenses->first->isLivingExpenses()->livingExpenses()->saveMany([
            LivingExpense::factory()->groceriesFoodAndAlcohol()->make(),
            LivingExpense::factory()->motorVehicleMaintenance()->make(),
            LivingExpense::factory()->electricity()->make(),
            LivingExpense::factory()->recreationAndEntertainment()->make(),
            LivingExpense::factory()->phoneAndInternet()->make(),
            LivingExpense::factory()->earlyChildhoodEducation()->make(),
            LivingExpense::factory()->familyMaintenance()->make(),
            LivingExpense::factory()->homeAndContentsInsurance()->make(),
            LivingExpense::factory()->publicSchooling()->make(),
            LivingExpense::factory()->otherGeneralLiving()->make(),
        ]);

        $expense = Expenses::fromModel($application->primaryApplicant(), $application->expenses->first->isLivingExpenses());

        expect($expense)
            ->netLivingExpenses->toFloat()->toBe(1000.00)
            ->netLivingExpensesFrequency->toBe(Frequency::monthly())
            ->forseeRepaymentAbilityChange->toBeFalse()
            ->foodAndGroceries->amount->toFloat()->toBe(100.00)
            ->utilities->amount->toFloat()->toBe(100.00)
            ->phoneAndInternet->amount->toFloat()->toBe(100.00)
            ->transport->amount->toFloat()->toBe(100.00)
            ->others->amount->toFloat()->toBe(600.00);
    });
});
