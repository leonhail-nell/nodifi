<?php

declare(strict_types=1);

use App\Calculators\LoanCalculators\Controllers\DeleteLoanCalculatorController;
use App\Models\Application\Calculator;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class)->group('Calculators', 'LoanCalculators');

beforeEach(function () {
    $this->user = $this->resolveActor('user');

    $this->calculator = Calculator::factory()
        ->for($this->user)
        ->amortisation()
        ->create(['application_id' => null]);
});

describe(DeleteLoanCalculatorController::class, function () {
    it('authorizes the endpoint', function () {
        deleteJson(route('api.v2.loan-calculators.delete', [
            'calculator' => $this->calculator,
        ]))->assertUnauthorized();
    });

    it('disallows user deleting not owned calculator', function () {
        Passport::actingAs($this->user);

        $calculator = Calculator::factory()
            ->for(User::factory()->create())
            ->create(['application_id' => null]);

        deleteJson(route('api.v2.loan-calculators.delete', [
            'calculator' => $calculator,
        ]))->assertForbidden();
    });

    it('disallows user deleting a calculator with related application', function () {
        Passport::actingAs($this->user);

        $calculator = Calculator::factory()
            ->for(User::factory()->create())
            ->create();

        expect($calculator->application)->not->toBeNull();

        deleteJson(route('api.v2.loan-calculators.delete', [
            'calculator' => $calculator,
        ]))->assertForbidden();
    });

    it('deletes calculator for authorized user', function () {
        Passport::actingAs($this->user);

        deleteJson(route('api.v2.loan-calculators.delete', [
            'calculator' => $this->calculator,
        ]))->assertNoContent();
    });

    it('disallows user deleting a non-amortisation calculator', function () {
        Passport::actingAs($this->resolveActor('user'));

        $calculator = Calculator::factory()
            ->financialScorecard()
            ->for(User::factory()->create())
            ->amortisation()
            ->create(['application_id' => null]);

        deleteJson(route('api.v2.loan-calculators.delete', [
            'calculator' => $calculator,
        ]))->assertForbidden();
    });
});
