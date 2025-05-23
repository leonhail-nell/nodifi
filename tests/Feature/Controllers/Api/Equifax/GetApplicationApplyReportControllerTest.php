<?php

declare(strict_types=1);

use App\Equifax\Controllers\GetApplicationApplyReportController;
use App\Equifax\Enums\FormRequest\ReportMethod;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use App\User;
use Illuminate\Testing\TestResponse;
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
            'report_type' => ReportType::Apply,
            'form_request' => [
                'firstGivenName' => 'John',
                'familyName' => 'Doe',
                'dateOfBirth' => '1990-01-01',
                'currentAddress' => [
                    'streetNumber' => '123',
                    'streetName' => 'Main',
                    'streetType' => 'ST',
                    'suburb' => 'Springfield',
                    'state' => 'NSW',
                    'postcode' => '2000',
                ],
            ],
        ]);
});

describe(GetApplicationApplyReportController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.equifax-reports.reports.apply.show', [
            'application' => $this->application->guid,
            'equifaxReport' => $this->report->id,
        ]))->assertUnauthorized();
    });

    it('prevents access to the endpoint if user does not belong to the application', function () {
        Passport::actingAs(User::factory()->active()->create());

        getJson(route('api.v2.equifax-reports.reports.apply.show', [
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

    it('prevents access to the endpoint if the report type is not Apply or CommercialApply', function () {
        withoutExceptionHandling();

        $this->report->update(['report_type' => ReportType::PpsrSearch]);

        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        getJson(route('api.v2.equifax-reports.reports.apply.show', [
            'application' => $this->application->guid,
            'equifaxReport' => $this->report->id,
        ]));
    })->throws(RuntimeException::class);

    it('returns the apply person report data if it exists and is owned by the user with the correct application', function () {
        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        getJson(route('api.v2.equifax-reports.reports.apply.show', [
            'application' => $this->application->guid,
            'equifaxReport' => $this->report->id,
        ]))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->id->toBe($this->report->id)
                ->reportType->toBe(ReportType::Apply->value)
                ->status->toBe(Status::Pending->value)
                ->requestedBy->toBe($this->user->name)
                ->reportMethod->toBe(ReportMethod::PersonalDetails->value)
                ->fileNumber->toBe('')
                ->individualData->firstName->toBe('John')
                ->individualData->lastName->toBe('Doe')
                ->individualData->dateOfBirth->toBe('1990-01-01')
                ->individualData->fullName->toBe('John Doe')
                ->currentAddress->streetNumber->toBe('123')
                ->currentAddress->streetName->toBe('Main')
                ->currentAddress->streetType->toBe('Street')
                ->currentAddress->suburb->toBe('Springfield')
                ->currentAddress->state->toBe('NSW')
                ->currentAddress->postcode->toBe('2000')
                ->currentAddress->fullAddress->toBe('123 Main Street, Springfield 2000')
            );
    });

    it('returns the commercial apply file report data if it exists and is owned by the user with the correct application', function () {
        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        $this->report->update([
            'report_type' => ReportType::CommercialApply,
            'form_request' => [
                'fileNumber' => '12324423',
                'reportMethod' => ReportMethod::FileNumber->value,
            ],
        ]);

        Passport::actingAs($this->user);

        getJson(route('api.v2.equifax-reports.reports.apply.show', [
            'application' => $this->application->guid,
            'equifaxReport' => $this->report->id,
        ]))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->id->toBe($this->report->id)
                ->reportType->toBe(ReportType::CommercialApply->value)
                ->status->toBe(Status::Pending->value)
                ->requestedBy->toBe($this->user->name)
                ->reportMethod->toBe(ReportMethod::FileNumber->value)
                ->fileNumber->toBe('12324423')
            );
    });
});
