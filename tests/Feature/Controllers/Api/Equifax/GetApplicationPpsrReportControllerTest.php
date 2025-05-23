<?php

declare(strict_types=1);

use App\Equifax\Controllers\GetApplicationPpsrReportController;
use App\Equifax\Enums\CollateralClass;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Enums\Status;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class)
    ->group('Equifax');

beforeEach(function () {
    $this->application = Application::factory()
        ->for($this->user = $this->resolveActor('user'), 'owner')
        ->for($this->user->defaultGroup)
        ->create();

    $this->report = EquifaxReport::factory()
        ->for($this->application)
        ->for($this->user)
        ->for($this->user->defaultGroup)
        ->create([
            'report_type' => ReportType::PpsrSearch,
            'form_request' => [
                'searchMethod' => SearchMethod::SerialNumber->value,
                'searchTerm' => 'test-serial-number',
                'numberType' => SerialNumberType::Vin->value,
                'searchMethod' => SearchMethod::SerialNumber->value,
                'collateralClass' => CollateralClass::MotorVehicle->value,
                'validateVIN' => false,
            ],
        ]);
});

describe(GetApplicationPpsrReportController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.equifax-reports.reports.ppsr.show', [
            'application' => $this->application->guid,
            'equifaxReport' => $this->report->id,
        ]))->assertUnauthorized();
    });

    it('prevents access to the endpoint if user does not belong to the application', function () {
        Passport::actingAs(User::factory()->active()->create());

        getJson(route('api.v2.equifax-reports.reports.ppsr.show', [
            'application' => $this->application->guid,
            'equifaxReport' => $this->report->id,
        ]))
            ->assertForbidden();
    });

    it('prevents access to the endpoint if user does not have equifax access', function () {
        Passport::actingAs($this->user);

        getJson(route('api.v2.equifax-reports.reports.ppsr.show', [
            'application' => $this->application->guid,
            'equifaxReport' => $this->report->id,
        ]))
            ->assertForbidden();
    });

    it('returns a forbidden response when the report is not aligned to the application provided', function () {
        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        $mismatchedApplication = Application::factory()->create();

        getJson(route('api.v2.equifax-reports.reports.ppsr.show', [
            'application' => $mismatchedApplication->guid,
            'equifaxReport' => $this->report->id,
        ]))
            ->assertForbidden();
    });

    it('throws an exception if the report is not of the correct type', function () {
        withoutExceptionHandling();

        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        // Remove the application relationship from the report
        $this->report->update(['report_type' => ReportType::Apply->value]);

        getJson(route('api.v2.equifax-reports.reports.ppsr.show', [
            'application' => $this->application->guid,
            'equifaxReport' => $this->report->id,
        ]));
    })->throws(RuntimeException::class);

    it('returns the pssr report data if it exists and owned by user with correct application', function () {
        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        getJson(route('api.v2.equifax-reports.reports.ppsr.show', [
            'application' => $this->application->guid,
            'equifaxReport' => $this->report->id,
        ]))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->id->not->toBeNull()
                ->externalId->not->toBeNull()
                ->status->toBe(Status::Pending->value)
                ->searchMethod->toBe(SearchMethod::SerialNumber->value)
                ->searchTerm->toBe('test-serial-number')
                ->collateralClass->toBe(CollateralClass::MotorVehicle->value)
                ->numberType->toBe(SerialNumberType::Vin->value)
                ->validateVin->toBeFalse()
                ->requestedBy->toBe($this->user->name)
            );
    });
});
