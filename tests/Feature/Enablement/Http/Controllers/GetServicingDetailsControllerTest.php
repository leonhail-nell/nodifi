<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\GetServicingDetailsController;
use App\Models\Application\Application;
use App\Models\Application as Models;

use App\User;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetServicingDetailsController::class, function () {
    it('authorises the endpoint', function () {
        $application = Models\Application::factory()->owned()->withPrimaryIndividualApplicant()->create();

        getJson(route('api.v2.applications.enablement.servicing-details', [
            'application' => $application->guid,
        ]))->assertUnauthorized();
    });

    it('prevents access if the user does not have permission to the provided application', function () {
        $application = Application::factory()->withLoan()->create([
            'owner_user_id' => User::factory()->active()->create()->id,
        ]);

        Passport::actingAs($this->resolveActor('user'));

        getJson(route('api.v2.applications.enablement.servicing-details', [
            'application' => $application->guid,
        ]))->assertForbidden();
    });

    it('displays servicing details correctly', function () {
        $application = Application::factory()->consumerJoint()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.servicing-details', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->surplus->value->toBe('137781.00')
                    ->commitment->value->toBe('29000.00')
                    ->incomes->toHaveCount(2)
                    ->incomes->{0}->name->not->toBeEmpty()
                    ->incomes->{0}->totalIncomesData->totalPrimaryIncome->value->toBe('119442.00')
                    ->incomes->{0}->totalIncomesData->totalSecondaryIncome->value->toBe('266.50')
                    ->incomes->{0}->totalIncomesData->totalIncome->value->toBe('119708.50')
                    ->incomes->{1}->name->not->toBeEmpty()
                    ->incomes->{1}->totalIncomesData->totalPrimaryIncome->value->toBe('12345.00')
                    ->incomes->{1}->totalIncomesData->totalSecondaryIncome->value->toBe('54587.50')
                    ->incomes->{1}->totalIncomesData->totalIncome->value->toBe('66932.50')
                    ->totalMonthlyIncome->value->toBe('186641.00')
                    ->totalExpenses->not->toBeEmpty();
            });
    });

    it('displays servicing details of commercial application', function () {
        $application = Application::factory()->commercialEntity()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.servicing-details', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->surplus->value->toBe('-29000.00')
                    ->commitment->value->toBe('29000.00')
                    ->incomes->toHaveCount(3)
                    ->totalMonthlyIncome->value->toBe('0.00')
                    ->totalExpenses->not->toBeEmpty();
            });
    });
});
