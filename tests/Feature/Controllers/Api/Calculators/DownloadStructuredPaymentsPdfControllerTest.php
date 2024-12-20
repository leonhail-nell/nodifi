<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Calculators\StructuredPayments\Controllers\DownloadStructuredPaymentsPdfController;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Enums\AmortisationCalculatorType;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Calculator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class)
    ->group('Calculators', 'AmortisationCalculator');

describe(DownloadStructuredPaymentsPdfController::class, function () {
    it('authenticates the amortisation schedule endpoint', function () {
        $application = Application::factory()->owned()->create();

        getJson(route('api.v2.calculators.structured-payments.loan.download-pdf', $application))
            ->assertUnauthorized();
    });

    it('authorises the amortisation schedule endpoint', function () {
        Passport::actingAs(test()->resolveActor('user'));

        $application = Application::factory()->owned()->create();

        getJson(route('api.v2.calculators.structured-payments.loan.download-pdf', $application))
            ->assertForbidden();
    });

    it('handles an application without amortisation schedule', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();

        getJson(route('api.v2.calculators.structured-payments.loan.download-pdf', $application))
            ->assertNotFound();
    });

    it('downloads pdf for loan with amortisation schedule', function () {
        Date::setTestNow('2020-06-25');
        Storage::fake();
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

        getJson(route('api.v2.calculators.structured-payments.loan.download-pdf', $application))
            ->assertOk()
            ->assertDownload("amortisation-schedule-{$application->guid}.pdf");
    })->skip(
        conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('handles missing calculator', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();

        getJson(route('api.v2.calculators.structured-payments.calculator.download-pdf', [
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

        getJson(route('api.v2.calculators.structured-payments.calculator.download-pdf', [
            'application' => $application->guid,
            'calculator' => $calculator->id,
        ]))
            ->assertNotFound();
    });

    it('throws if the calculator does align with the application guid', function () {
        withoutExceptionHandling();
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();

        $calculator = Calculator::factory()->create([
            'type' => CalculatorType::AmortisationCalculator,
            'input' => AmortisationFormData::fromArray([
                'name' => 'Amortisation Test',
                'type' => AmortisationCalculatorType::ChattelMortgageSSA->value,
                'wholesaleRate' => '8.54',
                'purchaseAmount' => '65000.00',
            ]),
        ]);

        getJson(route('api.v2.calculators.structured-payments.calculator.download-pdf', [
            'application' => $application->guid,
            'calculator' => $calculator->id,
        ]));
    })->throws(RuntimeException::class);

    it('downloads pdf for application quote with amortisation schedule', function () {
        Date::setTestNow('2020-06-25');
        Storage::fake();
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();

        $calculator = ApplicationQuote::factory()
            ->loanCalculator()
            ->for($application)
            ->create()
            ->loanCalculator;

        getJson(route('api.v2.calculators.structured-payments.calculator.download-pdf', [
            'application' => $application->guid,
            'calculator' => $calculator->id,
        ]))
            ->assertOk()
            ->assertDownload("amortisation-schedule-{$application->guid}.pdf");
    })->skip(
        conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );
});
