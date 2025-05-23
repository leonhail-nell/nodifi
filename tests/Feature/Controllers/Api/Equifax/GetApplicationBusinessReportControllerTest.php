<?php

declare(strict_types=1);

use App\Equifax\Controllers\GetApplicationBusinessReportController;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use App\User;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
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
            'report_type' => ReportType::CompanyBeneficialOwnership,
            'name' => 'Test Company',
            'description' => 'ACN: 000425865',
            'form_request' => [
                'organisationName' => 'Test Company',
                'acn' => '000425865',
            ],
        ]);
});

describe(GetApplicationBusinessReportController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.equifax-reports.reports.business.show', [
            'application' => $this->application->guid,
            'equifaxReport' => $this->report->id,
        ]))->assertUnauthorized();
    });

    it('prevents access to the endpoint if user does not belong to the application', function () {
        Passport::actingAs(User::factory()->active()->create());

        getJson(route('api.v2.equifax-reports.reports.business.show', [
            'application' => $this->application->guid,
            'equifaxReport' => $this->report->id,
        ]))
            ->assertForbidden();
    });

    it('prevents access to the endpoint if the report type is not BeneficialOwnership or CompanyFileCurrent', function () {
        withoutExceptionHandling();

        $this->report->update(['report_type' => ReportType::PpsrSearch]);

        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        getJson(route('api.v2.equifax-reports.reports.business.show', [
            'application' => $this->application->guid,
            'equifaxReport' => $this->report->id,
        ]));
    })->throws(BadRequestException::class);

    it('returns the business report data for BeneficialOwnership type', function () {
        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        getJson(route('api.v2.equifax-reports.reports.business.show', [
            'application' => $this->application->guid,
            'equifaxReport' => $this->report->id,
        ]))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->id->toBe($this->report->id)
                ->reportType->toBe(ReportType::CompanyBeneficialOwnership->value)
                ->status->toBe(Status::Pending->value)
                ->organisationName->toBe('Test Company')
                ->description->toBe('ACN: 000425865')
            );
    });

    it('returns the business report data for CompanyFileCurrent type', function () {
        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        $this->report->update([
            'report_type' => ReportType::CompanyFileCurrent,
            'description' => 'ACN: 123456789',
            'form_request' => [
                'organisationName' => 'Another Test Company',
                'acn' => '123456789',
            ],
        ]);

        Passport::actingAs($this->user);

        getJson(route('api.v2.equifax-reports.reports.business.show', [
            'application' => $this->application->guid,
            'equifaxReport' => $this->report->id,
        ]))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->id->toBe($this->report->id)
                ->reportType->toBe(ReportType::CompanyFileCurrent->value)
                ->status->toBe(Status::Pending->value)
                ->organisationName->toBe('Another Test Company')
                ->description->toBe('ACN: 123456789')
            );
    });
});
