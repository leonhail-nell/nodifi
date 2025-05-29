<?php

declare(strict_types=1);

use App\Calculators\LoanCalculators\Controllers\DownloadAmortisationScheduleCsvController;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Calculators', 'AmortisationCalculator');

describe(DownloadAmortisationScheduleCsvController::class, function () {
    it('authenticates the amortisation schedule endpoint', function () {
        $calculator = Calculator::factory()
            ->for(User::factory()->create())
            ->create();

        getJson(route('api.v2.loan-calculators.download', $calculator))
            ->assertUnauthorized();
    });

    it('authorises the amortisation schedule endpoint', function () {
        Passport::actingAs(test()->resolveActor('user'));

        $calculator = Calculator::factory()
            ->balancedAmortisation()
            ->for(User::factory()->create())
            ->create();

        getJson(route('api.v2.loan-calculators.download', $calculator))
            ->assertForbidden();
    });

    it('disallows user to access a non-amortisation calculator', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $calculator = Calculator::factory()
            ->financialScorecard()
            ->for($user)
            ->create(['application_id' => null]);

        getJson(route('api.v2.loan-calculators.download', $calculator))
            ->assertForbidden();
    });

    it('disallows user to access a calculator with related application', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $calculator = Calculator::factory()
            ->for(Application::factory()->for($user, 'owner'))
            ->create();

        getJson(route('api.v2.loan-calculators.download', $calculator))
            ->assertForbidden();
    });

    it('downloads csv with amortisation schedule', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $calculator = Calculator::factory()
            ->balancedAmortisation()
            ->for($user)
            ->create(['application_id' => null]);

        getJson(route('api.v2.loan-calculators.download', $calculator))
            ->assertOk()
            ->assertDownload("amortisation-schedule-{$calculator->id}.csv");
    });
});
