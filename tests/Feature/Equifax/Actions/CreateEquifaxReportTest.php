<?php

declare(strict_types=1);

use App\Equifax\Actions\CreateEquifaxReport;
use App\Equifax\Data\Requests\PpsrFormInput;
use App\Equifax\Enums\CollateralClass;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Enums\Status;
use App\Jobs\SubmitPpsr;
use App\Models\Application\Business;
use App\Models\Application\EquifaxReport;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use Illuminate\Support\Facades\Queue;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutExceptionHandling;

uses(
    TenantedTestCase::class,
)->group('Equifax');

describe(CreateEquifaxReport::class, function () {
    beforeEach(function () {
        $this->action = app(CreateEquifaxReport::class);
    });

    it('can create an standalone ppsr equifax report and submit the correct job', function () {
        Queue::fake([
            SubmitPpsr::class,
        ]);

        $report = $this->action->__invoke(
            reportType: ReportType::PpsrSearch,
            owner: $user = $this->resolveActor('group_app_manager'),
            request: new PpsrFormInput(
                searchTerm: 'test-serial-number',
                serialNumberType: SerialNumberType::MotorVehicleManufacturersNumber,
                searchMethod: SearchMethod::SerialNumber,
                collateralClass: CollateralClass::MotorVehicle,
            ),
            name: 'Motor Vehicle',
            description: 'Test description',
        );

        expect($report)
            ->toBeInstanceOf(EquifaxReport::class)
            ->id->not->toBeNull()
            ->user_id->toBe($user->id)
            ->group_id->toBe($user->default_group_id)
            ->report_type->toBe(ReportType::PpsrSearch)
            ->price->toFloat()->toBe(ReportType::PpsrSearch->toProduct()->price()->toFloat())
            ->name->toBe('Motor Vehicle')
            ->description->toBe('Test description')
            ->status->toBe(Status::Pending)
            ->form_request->toBe([
                'searchTerm' => 'test-serial-number',
                'numberType' => 'MotorVehicleManufacturersNumber',
                'searchMethod' => 'Serial Number',
                'collateralClass' => 'MotorVehicle',
            ]);

        Queue::assertPushed(SubmitPpsr::class);
    });

    it('will throw and error if the provided report type can not be submitted', function () {
        withoutExceptionHandling();

        $this->action->__invoke(
            reportType: ReportType::CompanyFileComprehensive,
            owner: $user = $this->resolveActor('group_app_manager'),
            request: new PpsrFormInput(
                searchTerm: 'test-serial-number',
                serialNumberType: null,
                collateralClass: null,
                searchMethod: SearchMethod::RegistrationNumber,
            ),
            description: 'Test description',
        );
    })->throws(RuntimeException::class);

    it('will attach a report to a valid parent', function (Person|Business|Purchase $for) {
        Queue::fake([
            SubmitPpsr::class,
        ]);
        $report = $this->action->__invoke(
            reportType: ReportType::PpsrSearch,
            owner: $this->resolveActor('group_app_manager'),
            request: new PpsrFormInput(
                searchTerm: 'test-serial-number',
                serialNumberType: SerialNumberType::MotorVehicleManufacturersNumber,
                collateralClass: CollateralClass::MotorVehicle,
                searchMethod: SearchMethod::SerialNumber,
            ),
            name: 'Motor Vehicle',
            description: 'Test description',
            for: $for
        );

        expect($report)
            ->hasParent()->toBeTrue()
            ->parent->id->toBe($for->id)
            ->and($for->equifaxReports)
            ->toHaveCount(1);
    })->with([
        'person' => fn () => Person::factory()->create(),
        'business' => fn () => Business::factory()->create(),
        'purchase' => fn () => Purchase::factory()->create(),
    ]);
});
