<?php

declare(strict_types=1);

use App\Calculators\Data\CalculatorData;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\LoanCalculators\Controllers\GetLoanCalculatorController;
use App\Models\Application as Models;
use App\Models\Application\Calculator;
use App\User;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('Calculators', 'LoanCalculators');

beforeEach(function () {
    $this->user = $this->resolveActor('user');

    $this->calculator = Calculator::factory()
        ->amortisation()
        ->for($this->user)
        ->create([
            'application_id' => null,
        ]);
});

describe(GetLoanCalculatorController::class, function () {
    it('authorizes the endpoint', function () {
        getJson(
            route('api.v2.loan-calculators.show', $this->calculator),
        )->assertUnauthorized();
    });

    it('disallows user if calculator has no owner', function () {
        Passport::actingAs($this->user);

        $calculator = Calculator::factory()->create([
            'application_id' => null,
        ]);

        expect($calculator->user)->toBeNull();

        getJson(route('api.v2.loan-calculators.show', $calculator))
            ->assertForbidden();
    });

    it('disallows user if calculator has related application', function () {
        Passport::actingAs($this->user);

        $calculator = Calculator::factory()
            ->for(Models\Application::factory()->for($this->user, 'owner'))
            ->create();

        expect($calculator->application)->not->toBeNull();

        getJson(route('api.v2.loan-calculators.show', $calculator))
            ->assertForbidden();
    });

    it('disallows user with no access in calculator', function () {
        Passport::actingAs($this->user);

        $calculator = Calculator::factory()
            ->for(User::factory()->create())
            ->create([
                'application_id' => null,
                'type' => CalculatorType::AmortisationCalculator,
            ]);

        getJson(route('api.v2.loan-calculators.show', $calculator))
            ->assertForbidden();
    });

    it('disallows user getting a non-amortisation calculator', function () {
        Passport::actingAs($this->resolveActor('user'));

        $calculator = Calculator::factory()
            ->financialScorecard()
            ->for(User::factory()->create())
            ->amortisation()
            ->create(['application_id' => null]);

        getJson(route('api.v2.loan-calculators.show', $calculator))
            ->assertForbidden();
    });

    it('shows calculator for authorized user', function () {
        Passport::actingAs($this->user);

        getJson(route('api.v2.loan-calculators.show', $this->calculator))
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and($response->json())
                    ->id->toBe($this->calculator->id)
                    ->input->not->toBeNull()
                    ->type->toBe(CalculatorType::AmortisationCalculator->value)
            );
    });
});
