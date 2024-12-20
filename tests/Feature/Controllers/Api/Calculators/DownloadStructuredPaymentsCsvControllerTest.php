<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Calculators\StructuredPayments\Controllers\DownloadStructuredPaymentsCsvController;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Enums\AmortisationCalculatorType;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Calculator;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Calculators', 'AmortisationCalculator');

describe(DownloadStructuredPaymentsCsvController::class, function () {
    it('authenticates the amortisation schedule endpoint', function () {
        $application = Application::factory()->owned()->create();

        getJson(route('api.v2.calculators.structured-payments.loan.download-csv', $application))
            ->assertUnauthorized();
    });

    it('authorises the amortisation schedule endpoint', function () {
        Passport::actingAs(test()->resolveActor('user'));

        $application = Application::factory()->owned()->create();

        getJson(route('api.v2.calculators.structured-payments.loan.download-csv', $application))
            ->assertForbidden();
    });

    it('handles application without amortisation schedule', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();

        getJson(route('api.v2.calculators.structured-payments.loan.download-csv', $application))
            ->assertNotFound();
    });

    it('downloads csv for application with amortisation schedule', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();
        $application->calculators()->create([
            'type' => CalculatorType::AmortisationCalculator,
            'input' => AmortisationFormData::fromArray([
                'name' => 'Amortisation Test',
                'type' => AmortisationCalculatorType::ChattelMortgageSSA->value,
                'wholesaleRate' => '8.54',
                'purchaseAmount' => '65000.00',
            ]),
        ]);

        getJson(route('api.v2.calculators.structured-payments.loan.download-csv', $application))
            ->assertOk()
            ->assertDownload("amortisation-schedule-{$application->guid}.csv");
    });

    it('handles missing calculator', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();

        getJson(route('api.v2.calculators.structured-payments.calculator.download-csv', [
            'application' => $application->guid,
            'calculator' => 'foobar',
        ]))
            ->assertNotFound();
    });

    it('handles invalid calculator', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();

        $calculator = $application->calculators()->save(
            Calculator::factory()->propertyDevelopmentFundingWorksheet()->create()
        );

        getJson(route('api.v2.calculators.structured-payments.calculator.download-csv', [
            'application' => $application->guid,
            'calculator' => $calculator->id,
        ]))
            ->assertNotFound();
    });

    it('downloads csv for application quote with amortisation schedule', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();

        $calculator = ApplicationQuote::factory()
            ->loanCalculator()
            ->for($application)
            ->create()
            ->loanCalculator;

        getJson(route('api.v2.calculators.structured-payments.calculator.download-csv', [
            'application' => $application->guid,
            'calculator' => $calculator->id,
        ]))
            ->assertOk()
            ->assertDownload("amortisation-schedule-{$application->guid}.csv");
    });
});
