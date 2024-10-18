<?php

declare(strict_types=1);

use App\Calculators\Data\CalculatorData;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\StructuredPayments\Controllers\GetStructuredPaymentsController;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Enums\AmortisationCalculatorType;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Calculator;
use Illuminate\Testing\Fluent\AssertableJson;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Calculators', 'AmortisationCalculator');

describe(GetStructuredPaymentsController::class, function () {
    it('authenticates the amortisation schedule endpoint', function () {
        $application = Application::factory()->owned()->create();

        getJson(route('api.v2.calculators.structured-payments.loan.show', $application))
            ->assertUnauthorized();
    });

    it('authorises the amortisation schedule endpoint', function () {
        Passport::actingAs(test()->resolveActor('user'));

        $application = Application::factory()->owned()->create();

        getJson(route('api.v2.calculators.structured-payments.loan.show', $application))
            ->assertForbidden();
    });

    it('handles application without amortisation schedule', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();

        getJson(route('api.v2.calculators.structured-payments.loan.show', $application))
            ->assertNotFound();
    });

    it('returns application with amortisation schedule', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();
        $application->calculators()->create([
            'type' => CalculatorType::AmortisationCalculator,
            'input' => AmortisationFormData::fromArray([
                'name' => 'Amortisation Test',
                'type' => AmortisationCalculatorType::ChattelMortgageSSA->value,
            ]),
        ]);

        getJson(route('api.v2.calculators.structured-payments.loan.show', $application))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(CalculatorData::class)
            )
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('input', fn (AssertableJson $json) => $json
                    ->where('name', 'Amortisation Test')
                    ->where('type', AmortisationCalculatorType::ChattelMortgageSSA->value)
                    ->etc()
                )
                ->etc()
            );
    });

    it('returns the correct amortisation schedule', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()
            ->owned($user)
            ->create();

        ApplicationQuote::factory()
            ->loanCalculator()
            ->for($application)
            ->create();

        $application->calculators()->create([
            'id' => '999999999999999999',
            'type' => CalculatorType::AmortisationCalculator,
            'input' => AmortisationFormData::fromArray([
                'name' => 'Amortisation Test',
                'type' => AmortisationCalculatorType::ChattelMortgageSSA->value,
            ]),
        ]);

        getJson(route('api.v2.calculators.structured-payments.loan.show', $application))
            ->assertOk()
            ->assertJson([
                'id' => '999999999999999999',
            ]);
    });

    it('handles missing amortisation schedule', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();

        getJson(route('api.v2.calculators.structured-payments.calculator.show', [
            'application' => $application->guid,
            'calculator' => 'asdf',
        ]))
            ->assertNotFound();
    });

    it('handles incorrect calculator', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();

        $calculator = $application->calculators()->save(
            Calculator::factory()->propertyDevelopmentFundingWorksheet()->create()
        );

        getJson(route('api.v2.calculators.structured-payments.calculator.show', [
            'application' => $application->guid,
            'calculator' => $calculator->id,
        ]))
            ->assertNotFound();
    });

    it('can return a amortisation schedule for a valid application quote', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()
            ->owned($user)
            ->create();

        $calculator = ApplicationQuote::factory()
            ->loanCalculator()
            ->for($application)
            ->create()
            ->loanCalculator;

        $application->calculators()->create([
            'id' => '999999999999999999',
            'type' => CalculatorType::AmortisationCalculator,
            'input' => AmortisationFormData::fromArray([
                'name' => 'Amortisation Test',
                'type' => AmortisationCalculatorType::ChattelMortgageSSA->value,
            ]),
        ]);

        getJson(route('api.v2.calculators.structured-payments.calculator.show', [
            $application,
            $calculator,
        ]))
            ->assertOk()
            ->assertJson([
                'id' => $calculator->id,
            ]);
    });
});
