<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Calculators\StructuredPayments\Controllers\DownloadStructuredPaymentsController;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Enums\AmortisationCalculatorType;
use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Calculators', 'AmortisationCalculator');

describe(DownloadStructuredPaymentsController::class, function () {
    it('authenticates the amortisation schedule endpoint', function () {
        $application = Application::factory()->owned()->create();

        getJson(route('api.v2.calculators.structured-payments.download', $application))
            ->assertUnauthorized();
    });

    it('authorises the amortisation schedule endpoint', function () {
        Passport::actingAs(test()->resolveActor('user'));

        $application = Application::factory()->owned()->create();

        getJson(route('api.v2.calculators.structured-payments.download', $application))
            ->assertForbidden();
    });

    it('handles application without amortisation schedule', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();

        getJson(route('api.v2.calculators.structured-payments.download', $application))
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
            ]),
        ]);

        getJson(route('api.v2.calculators.structured-payments.download', $application))
            ->assertOk()
            ->assertDownload("amortisation-schedule-{$application->guid}.csv");
    });
});
